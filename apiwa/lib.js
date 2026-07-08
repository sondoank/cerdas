require("dotenv").config();
const {
    default: makeWASocket,
    DisconnectReason,
    useMultiFileAuthState,
    msgRetryCounterMap,
    prepareWAMessageMedia,
    fetchLatestBaileysVersion,
    delay,
} = require("@whiskeysockets/baileys");
const mime = require('mime-types'); 
const qrcode = require("qrcode");
const fs = require("fs");
const P = require("pino");
const moment = require("moment");
const axios = require("axios");
const { SendPusher } = require("./pusher");
const { ToPhone, ToWa, downloadImage } = require("./Helper");
const {
    InsertOrCreate,
    createTable,
    getAllSessions,
    getDataByToken,
    setSessionValue,
    deleteSession,
    insertLog,
} = require("./mysql");

const DEBUG_MODE = true;
const QR = {};
const sock = {};
const LAYANAN = "apiwa";
const wa_prefix = process.env.WA_PREFIX || LAYANAN;
const URL_CALLBACK = process.env.URL_CALLBACK || "";
const path = require("path");

const sendMessageWTyping = async (sock, jid, msg, pause = 500) => {
	await sock.presenceSubscribe(jid);
	await delay(pause);
	await sock.sendPresenceUpdate('composing', jid);
	await delay(pause);
	await sock.sendPresenceUpdate('paused', jid);
	return await sock.sendMessage(jid, msg);
};

const StartSocket = async (token) => {
    let NewSession = true;
    QR[token] = "OFFLINE";
    if (sock[token]) sock[token] = undefined;

    const sessionPath = `./session/${LAYANAN}/${token}`;
    const dataPath = `${sessionPath}/data`;
    const tokenFile = `${dataPath}/auth.json`;

    if (!fs.existsSync(`./session/${LAYANAN}`)) {
        fs.mkdirSync(`./session/${LAYANAN}`, { recursive: true });
    }

    if (!fs.existsSync(dataPath)) {
        fs.mkdirSync(dataPath, { recursive: true });
    }

    // Logic to protect existing session folder if auth.json is missing but folder exists
    // Baileys useMultiFileAuthState will regenerate creds if missing
    if (NewSession && !fs.existsSync(tokenFile) && fs.existsSync(sessionPath)) {
        console.log("Protecting session dir (metadata missing)", sessionPath);
        NewSession = false;
    }

    const { state, saveCreds } = await useMultiFileAuthState(sessionPath);
    const { version, isLatest } = await fetchLatestBaileysVersion();
    console.log(`Token: ${token} using WA v${version.join(".")}, isLatest: ${isLatest}`);

    sock[token] = makeWASocket({
        logger: P({ level: "silent" }),
        printQRInTerminal: false,
        connectTimeoutMs: 60000,
        defaultQueryTimeoutMs: 0,
        keepAliveIntervalMs: 10000,
        auth: state,
        version,
        msgRetryCounterMap,
    });
    sock[token].ev.on("creds.update", saveCreds);

    sock[token].ev.on("connection.update", async (update) => {
        const { connection, lastDisconnect } = update;
        let data = undefined;

        if (connection === "close") {
            QR[token] = "OFFLINE";
            let profilePic = undefined;
            
            const statusCode = lastDisconnect.error?.output?.statusCode;
            const shouldReconnect = statusCode !== DisconnectReason.loggedOut;

            if (shouldReconnect) {
                let pesanError =
                    lastDisconnect?.error?.output?.payload?.message || "-";
                
                if (DEBUG_MODE)
                    console.log(
                        "connection reset",
                        token,
                        connection,
                        pesanError,
                        "reconnecting..."
                    );
                
                // Don't delete session on temporary errors (Connection Failure, Stream Errored, Timed Out)
                setTimeout(() => {
                    if (pesanError !== "Stream Errored (conflict)")
                        StartSocket(token);
                }, 5000);
            } else {
                console.log("Device logged out or session invalid", token);
                if (fs.existsSync(tokenFile)) fs.unlinkSync(tokenFile);
                // Also clean up session path to ensure a fresh start on next scan
                if (fs.existsSync(sessionPath)) {
                    try {
                        fs.rmSync(sessionPath, { recursive: true, force: true });
                    } catch (e) {
                        console.error("Failed to cleanup session path", e);
                    }
                }
                await deleteSession(token);
            }
            // send callback
            if (URL_CALLBACK) {
                let data = {
                    token: token,
                    message: "OFFLINE",
                    phone: null,
                    name: null,
                    URL_CALLBACK: URL_CALLBACK,
                    pic: profilePic,
                };
                try {
                    await axios.post(URL_CALLBACK + "/status", data);
                } catch (error) {
                    // console.log("Error callback", error);
                }
            }
        }

        if (connection == "open") {
            let Profile = await sock[token]?.authState?.creds?.me;
            let profileId = Profile?.id;
            let profilePic = undefined;
            try {
                profilePic =
                    (await sock[token].profilePictureUrl(profileId, "image")) ??
                    "";
            } catch (error) {
                profilePic = "";
            }
            if (!ToPhone(profileId)) {
                if (DEBUG_MODE)
                    console.log(
                        "Gagal mendapatkan nomor wa",
                        QR[token],
                        token,
                        Profile?.id
                    );
            } else {
                QR[token] = "ONLINE";
                let profileName = sock[token].user?.name || Profile.name || '..';
                let profilePhone = ToPhone(sock[token].user?.id) || null;
                data = {
                    token: token,
                    message: "ONLINE",
                    phone: profilePhone,
                    name: profileName,
                    URL_CALLBACK: URL_CALLBACK,
                    pic: profilePic,
                    user: sock[token].user,
                };
                SendPusher("apiwa", "status", data);
                fs.writeFileSync(tokenFile, JSON.stringify(data));
                console.log(
                    "Client is ready!",
                    token,
                    "bls",
                    profilePhone,
                    profileName
                );
                // Insert or update session
                await InsertOrCreate(
                    token,
                    profilePhone,
                    profileName,
                    null,
                    "ONLINE",
                    JSON.stringify(data)
                );
                // Insert or update log
                insertLog(token, profilePhone, "ONLINE");
                // send callback
                if (URL_CALLBACK) {
                    try {
                        await axios.post(URL_CALLBACK + "/status", data);
                    } catch (error) {
                        console.log("Error callback", error);
                    }
                }
            }
        }

        if (update.qr) {
            console.log("QR", token, update.qr, wa_prefix);
            QR[token] = (await qrcode.toDataURL(update.qr)) || undefined;
            setSessionValue(token, "status", "OFFLINE");
            SendPusher("apiwa", "qrcode_" + wa_prefix + token, {
                token: token,
                qr: QR[token],
                update_at: moment().format("YYYY-MM-DD HH:mm:ss"),
            });
            // karena belum online maka  hapus device dari session database
            await deleteSession(token);
        }

        if (data) {
            let mystatus = QR[token] == "ONLINE" ? "ONLINE" : "OFFLINE";
            // console.log('Connection update', token, mystatus, data);
        }
    });

    sock[token].ev.on("messages.upsert", async (m) => {
        console.log("callback =>",token, m);
        try {
            const msg = m.messages[0];
            const from = msg.key.remoteJid;
            const text =
                msg.message?.conversation ||
                msg.message?.extendedTextMessage?.text ||
                "";
            try {
    			if (text == '!ping') {
    				await sock[token].readMessages(msg.key.remoteJid, msg.key.participant, [msg.key.id]);
    				await sendMessageWTyping(sock, msg.key.remoteJid, { text: 'PONG *' + msg.key.remoteJid + "*" });
    			}
    			if (text == '!id') {				
    				await sock[token].readMessages(msg.key.remoteJid, msg.key.participant, [msg.key.id]);
    				await sendMessageWTyping(sock, msg.key.remoteJid, { text:  `*Your ID :* ${msg.key.remoteJid}` + '\n' + `*MID :* ${msg.key.id}` + '\n' + `*APPID :* ${token}`});
    			}			
    		} catch (error) {
    			console.log('log test :', error);
    		}
            if (URL_CALLBACK) {
                try {
                    // broadcast
                    let broadcast =
                        m.messages[0].key.remoteJid == "status@broadcast"
                            ? "Y"
                            : "N";
                    // jika broadcast maka tidak kirim callback
                    if (broadcast == "Y") return;
                    let typex = m?.messages[0]?.message ? true : false;
                    if (!typex) {
                        console.log('Callback error', m);
                        return;
                    }
                    await axios.post(URL_CALLBACK, {
                        token: token,
                        phone: ToPhone(m.messages[0].key.remoteJid),
                        fromMe: m.messages[0].key.fromMe,
                        pushName: m.messages[0].pushName || "",
                        text:
                            m.messages[0].message?.conversation ||
                            m.messages[0].message?.extendedTextMessage?.text ||
                            "",
                        messages: JSON.stringify(m.messages),
                        type: Object.keys(m.messages[0].message)[0] || "unknow",
                        update_at: moment().format("YYYY-MM-DD HH:mm:ss"),
                    });
                    // console.log('Callback success', m);
                } catch (error) {
                    console.log("Error callback", error);
                }
            }
            // SendPusher('apiwa', 'message', { token: token, message: m, 'update_at': moment().format('YYYY-MM-DD HH:mm:ss') });
        } catch (error) {
            console.log("Terima pesan error", error);
        }

        try {
            function sleep(ms) {
                return new Promise((resolve) => setTimeout(resolve, ms));
            }
            let remJid = m.messages[0].key.remoteJid;
            let frome = m.messages[0].key.fromMe;
            let sessionPath = `./session/${LAYANAN}/${token}/data/config.json`;
            if (fs.existsSync(sessionPath)) {
                let cekSet = JSON.parse(fs.readFileSync(sessionPath));
                cekSet.readstory = cekSet.readstory ? cekSet.readstory : "N";
                if (
                    remJid == "status@broadcast" &&
                    frome == false &&
                    cekSet.readstory == "Y"
                ) {
                    let status =
                        m.messages[0].message?.protocolMessage?.type || "Y";
                    let phn = m.messages[0].key.participant || "phn null";
                    if (status != 0) {
                        await sleep(3000);
                        await sock[token].readMessages([m.messages[0].key]);
                    }
                }
            }
        } catch (error) {
            console.log("read story error", error);
        }
    });

    sock[token].ev.on("contacts.upsert", (contacts) => {
        let cekfile = `./session/${LAYANAN}/${token}/data/contacts.json`;
        let kontak = {};
        if (fs.existsSync(cekfile)) {
            try {
                let data = JSON.parse(fs.readFileSync(cekfile));
                kontak[token] = data;
            } catch {
                kontak[token] = [];
            }
        } else {
            kontak[token] = [];
        }
        if (contacts) {
            contacts.forEach(function (contact) {
                kontak[token].push({
                    phone: ToPhone(contact.id),
                    name: contact.name || contact.notify,
                });
            });
            fs.writeFileSync(cekfile, JSON.stringify(kontak[token]));
            // update session
            setSessionValue(token, "contacts", JSON.stringify(kontak[token]));
            delete kontak[token];
        }
    });

    sock[token].ev.on("call", (m) => {
        try {
            const _call = m[0];
            if (_call.status == "offer") {
                let sessionPath = `./session/${LAYANAN}/${token}.json`;
                if (fs.existsSync(sessionPath)) {
                    let data = JSON.parse(fs.readFileSync(sessionPath));
                    if (data.reject_call == "Y" && data.reject_message) {
                        let from = ToPhone(_call.from);
                        let exludePhone = data.reject_exclude_phone;
                        console.log("call", from, token);
                        if (exludePhone.indexOf(from) == -1) {
                            sock[token].rejectCall(_call.id, _call.from);
                            sock[token].sendMessage(_call.from, {
                                text: data.reject_message,
                            });
                        }
                    }
                }
            }
        } catch (error) {
            if (DEBUG_MODE) console.log("Terima panggilan error", error);
        }
    });

    sock[token].ev.on("messages.update", (m) => {
        let cekfile = `./session/${LAYANAN}/${token}/data/messages.json`;
        if (fs.existsSync(cekfile)) {
            try {
                let data = JSON.parse(fs.readFileSync(cekfile));
                data.push(m);
                fs.writeFileSync(cekfile, JSON.stringify(data));
            } catch {
                fs.writeFileSync(cekfile, JSON.stringify([m]));
            }
        }
    });

    sock[token].ev.on("presence.update", (m) => {
        let cekfile = `./session/${LAYANAN}/${token}/data/p_${token}.json`;
        if (fs.existsSync(cekfile)) {
            try {
                let data = JSON.parse(fs.readFileSync(cekfile));
                data.push(m);
                fs.writeFileSync(cekfile, JSON.stringify(data));
            } catch {
                fs.writeFileSync(cekfile, JSON.stringify([m]));
            }
        }
    });
    return sock[token];
};

async function SendMessage(token, phone, data) {
    if (!sock[token]) {
        return { status: "OFFLINE", message: "whatsapp offline" };
    }
    // cek sock[token].user jika null maka kirim pesan offline
    if (sock[token].user == null) {
        return { status: "OFFLINE", message: "whatsapp offline" };
    }

    let phoneTo = ToWa(phone);
    let res = await sock[token].sendMessage(phoneTo, data);
    return res;
}

// sendText
async function sendText(token, phone, text) {
    let res = await SendMessage(token, phone, { text: text });
    return res;
}

// logic sendImage
async function sendImage(token, phone, image, text) {
    try {
        // Ekstrak nama file dari URL (misalnya: av-uOYYBhad.jpg)
        // const fileName = path.basename(image);
        // const downloadsDir = path.join(
        //     "D:",
        //     "www",
        //     "aiwhat.in",
        //     "apiwa",
        //     "downloads"
        // );
        // const imagePath = path.join(downloadsDir, fileName);

        // // Pastikan folder 'downloads' ada
        // if (!fs.existsSync(downloadsDir)) {
        //     fs.mkdirSync(downloadsDir, { recursive: true });
        // }

        // // Mengunduh gambar ke folder 'downloads'
        // await downloadImage(image, imagePath);

        // // Periksa apakah gambar berhasil diunduh
        // if (!fs.existsSync(imagePath)) {
        //     throw new Error("Image download failed, file does not exist.");
        // }

        // // Membaca gambar sebagai buffer
        // const imageBuffer = fs.readFileSync(imagePath);

        // if (imageBuffer && imageBuffer.length > 0) {
        //     const mediaMessage = await SendMessage(
        //         { image: imageBuffer },
        //         { caption: text }
        //     );
        //     // Kirim pesan gambar
        //     await sock[token].sendMessage(ToWa(phone), mediaMessage);
        // } else {
        //     console.error("Gambar tidak valid atau tidak dapat dibaca");
        // }

        const fileName = path.basename(image);
        console.log('name', fileName);
        const mimeType = 'image/jpeg';
        // const mimeType = mime.lookup(imagePath) || 'image/jpeg';
        const mediaType = 'image';

        messageContent = {
            [mediaType]: {
                url: image,
                mimetype: mimeType,
                fileName: fileName,
          },
         caption: text
        };
        if(!sock[token]){
            return {
                status: "ERROR",
                message: "device offline",
            };
        }
       let res = await sock[token].sendMessage(ToWa(phone), messageContent);

        return res;
    } catch (error) {
        console.error("Error sending image:", error);
        return {
            status: "ERROR",
            message: error.message || "Failed to send image.",
        };
    }
}

// // old sendImage
// async function sendImage(token, phone, image, caption) {
//     console.log(token, phone, image, caption);
//     let res = await SendMessage(token, phone, {
//         image: image,
//         caption: caption,
//     });
//     return res;
// }

// onWhatsApp
async function CekWhatsapp(token, phone) {
    if (!sock[token]) {
        return { status: "OFFLINE", message: "whatsapp offline" };
    }
    // cek sock[token].user jika null maka kirim pesan offline
    if (sock[token].user == null) {
        return { status: "OFFLINE", message: "whatsapp offline" };
    }

    let phoneTo = ToWa(phone);
    let res = await sock[token].onWhatsApp(phoneTo);
    return res;
}

// start socket
async function start(token) {
    try {
        // cek token jika ada maka cek status
    if (sock[token]) {
        let status = sock[token].user ? "ONLINE" : "OFFLINE";
        if (status == "ONLINE") {
            // deja 5 detik
            let profileId = sock[token].user.id;
            let profilePic =
                (await sock[token]?.profilePictureUrl(profileId, "image")) ??
                null;
            // jika profilePic null maka coba lagi
            if (profilePic == null) {
                await new Promise((resolve) => setTimeout(resolve, 3000));
                profilePic =
                    (await sock[token].profilePictureUrl(profileId, "image")) ??
                    "";
            }
            let phone = ToPhone(profileId);
            return {
                status: "ONLINE",
                phone,
                message: "whatsapp online",
                token: token,
                pic: profilePic,
                name: sock[token].user.name,
                user: sock[token].user,
            };
        } else {
            // jika status offline maka cek qr
            return {
                status: "OFFLINE",
                message: "whatsapp offline",
                qrcode: QR[token],
            };
        }
    }
    // jika token tidak ada maka start socket
    await StartSocket(token);
    return {
        status: "Start",
        message: "Start Device",
        token: token,
        user: sock[token].user,
    };
    } catch (error) {
        console.log("Start error", error);
        return {
            status: "ERROR",
            message: error.message || "Failed to start socket.",
        };
    }
}

// destroy socket and logout
async function destroy(token) {
    if (sock[token]) {
        try {
            sock[token].logout();
        } catch (error) {
            console.log("logout error ", error);
        }
        try {
            const sessionPath = `./session/${LAYANAN}/${token}`;
            console.log("delete file session", sessionPath);

            if (fs.existsSync(sessionPath)) {
                // Menghapus direktori beserta isinya
                fs.rmSync(sessionPath, { recursive: true, force: true });
                console.log("Direktori dan file berhasil dihapus.");
            } else {
                console.log("File not found");
            }
            // delete sock[token] Qr[token]
            delete sock[token];
            delete QR[token];
            // delete session
            deleteSession(token);
        } catch (error) {
            console.log("destroy error", error);
        }
    }
    return { status: "OFFLINE", message: "whatsapp offline" };
}

module.exports = {
    start,
    SendMessage,
    CekWhatsapp,
    destroy,
    sendText,
    sendImage,
};
