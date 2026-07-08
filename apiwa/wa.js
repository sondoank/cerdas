const { default: makeWASocket, DisconnectReason, useMultiFileAuthState, msgRetryCounterMap } = require('@whiskeysockets/baileys');
const qrcode = require('qrcode');
const fs = require('fs');
const P = require('pino');
const moment = require('moment');
const axios = require('axios');
const { SendPusher } = require('./pusher');
const { ToPhone, ToWa } = require('./Helper');

const DEBUG_MODE = true;
const QR = {};
const sock = {};
const LAYANAN = 'apiwa';
const URL_CALLBACK = 'https://aiwhat.in/api/whatsapp/payroll-webhook';



const ensureDirectoryExistence = (dir) => {
    if (!fs.existsSync(dir)) {
        fs.mkdirSync(dir, { recursive: true });
    }
};

const readJsonFile = (filePath) => {
    try {
        return JSON.parse(fs.readFileSync(filePath));
    } catch {
        return null;
    }
};

const writeJsonFile = (filePath, data) => {
    fs.writeFileSync(filePath, JSON.stringify(data));
};

const handleConnectionError = (error, token) => {
    let pesanError = error?.output?.payload?.message || '-';
    if (DEBUG_MODE) console.log('connection reset', token, pesanError);
    if (pesanError === 'Connection Failure' || pesanError === 'Stream Errored') {
        IsLogout(token, LAYANAN);
        QR[token] = 'OFFLINE';
        sock[token] = undefined;
    }
    setTimeout(() => {
        if (pesanError !== 'Stream Errored (conflict)') StartSocket(token);
    }, 5000);
};

const handleConnectionOpen = async (token) => {
    let Profile = await sock[token]?.authState?.creds?.me;
    let profileId = Profile?.id;
    let profilePic = '';

    try {
        profilePic = await sock[token].profilePictureUrl(profileId, 'image') || '';
    } catch (error) {
        profilePic = '';
    }

    if (!ToPhone(profileId)) {
        if (DEBUG_MODE) console.log('Gagal mendapatkan nomor wa', QR[token], token, Profile?.id);
    } else {
        QR[token] = 'ONLINE';
        let profileName = sock[token].user?.name || Profile.name || '-';
        let profilePhone = ToPhone(sock[token].user?.id) || null;
        let data = { 'token': token, 'message': 'ONLINE', 'phone': profilePhone, 'name': profileName, 'URL_CALLBACK': URL_CALLBACK, 'pic': profilePic, user: sock[token].user };
        SendPusher('apiwa', 'status', data);
        writeJsonFile(`${dataPath}/auth.json`, data);
        console.log('Client is ready!', 'bls', profilePhone, profileName);
    }
};

const handleMessageUpsert = async (m, token) => {
    try {
        if (URL_CALLBACK && m.messages && m.messages.length > 0) {
            const msg = m.messages[0];
            if (!msg.key.fromMe && msg.message && msg.key.remoteJid && !msg.key.remoteJid.includes('@g.us')) {
                let text = msg.message.conversation || msg.message.extendedTextMessage?.text || '';
                if (text) {
                    let phone = msg.key.remoteJid.split('@')[0];
                    let payload = {
                        device_id: token, // Using token as device_id since it's the session ID
                        phone: phone,
                        message: text,
                        sender: msg.pushName || ''
                    };
                    // Don't wait to avoid blocking the socket
                    axios.post(URL_CALLBACK, payload).catch(e => {
                        if (DEBUG_MODE) console.log('Webhook error:', e.message);
                    });
                }
            }
        }
        SendPusher('apiwa', 'message', { token: token, message: m, 'update_at': moment().format('YYYY-MM-DD HH:mm:ss') });
    } catch (error) {
        if (DEBUG_MODE) console.log('Terima pesan error', error);
    }

    try {
        const remJid = m.messages[0].key.remoteJid;
        const frome = m.messages[0].key.fromMe;
        const sessionPath = `./session/${LAYANAN}/${token}/data/config.json`;
        const cekSet = readJsonFile(sessionPath) || {};

        if (remJid === 'status@broadcast' && !frome && cekSet.readstory === 'Y') {
            const status = m.messages[0].message?.protocolMessage?.type || 'Y';
            const phn = m.messages[0].key.participant || 'phn null';
            if (status !== 0) {
                await new Promise(resolve => setTimeout(resolve, 3000));
                await sock[token].readMessages([m.messages[0].key]);
            }
        }
    } catch (error) {
        console.log('read story error', error);
    }
};

const handleContactsUpsert = (contacts, token) => {
    const cekfile = `./session/${LAYANAN}/${token}/data/contacts.json`;
    let kontak = readJsonFile(cekfile) || [];

    contacts.forEach(contact => {
        kontak.push({
            'phone': ToPhone(contact.id),
            'name': contact.name ||             contact.notify,
        });
    });

    writeJsonFile(cekfile, kontak);
};

const handleCall = (m, token) => {
    try {
        const _call = m[0];
        if (_call.status === 'offer') {
            const sessionPath = `./session/${LAYANAN}/${token}.json`;
            const data = readJsonFile(sessionPath);
            if (data && data.reject_call === "Y" && data.reject_message) {
                const from = ToPhone(_call.from);
                const excludePhone = data.reject_exclude_phone;
                console.log('call', from, token);
                if (!excludePhone.includes(from)) {
                    sock[token].rejectCall(_call.id, _call.from);
                    sock[token].sendMessage(_call.from, { text: data.reject_message });
                }
            }
        }
    } catch (error) {
        if (DEBUG_MODE) console.log('Terima panggilan error', error);
    }
};

const handleMessagesUpdate = (m, token) => {
    const cekfile = `./session/${LAYANAN}/${token}/data/messages.json`;
    const data = readJsonFile(cekfile) || [];
    data.push(m);
    writeJsonFile(cekfile, data);
};

const handlePresenceUpdate = (m, token) => {
    const cekfile = `./session/${LAYANAN}/${token}/data/p_${token}.json`;
    const data = readJsonFile(cekfile) || [];
    data.push(m);
    writeJsonFile(cekfile, data);
};

let NewSession = true;
const StartSocket = async (token) => {
    QR[token] = 'OFFLINE';
    if (sock[token]) sock[token] = undefined;

    const sessionPath = `./session/${LAYANAN}/${token}`;
    const dataPath = `${sessionPath}/data`;
    const tokenFile = `${dataPath}/auth.json`;

    ensureDirectoryExistence(`./session/${LAYANAN}`);
    ensureDirectoryExistence(dataPath);

    if (NewSession && !fs.existsSync(tokenFile) && fs.existsSync(sessionPath)) {
        console.log('Hapus dir token', sessionPath);
        NewSession = false;
    }

    const { state, saveCreds } = await useMultiFileAuthState(sessionPath);
    sock[token] = makeWASocket({
        logger: P({ level: 'silent' }),
        printQRInTerminal: true,
        auth: state,
        msgRetryCounterMap,
        version: [2, 3000, 1027934701],
    });
    sock[token].ev.on('creds.update', saveCreds);

    sock[token].ev.on('connection.update', async (update) => {
        const { connection, lastDisconnect } = update;

        if (connection === 'close') {
            QR[token] = 'OFFLINE';
            if (lastDisconnect.error?.output?.statusCode !== DisconnectReason.loggedOut) {
                handleConnectionError(lastDisconnect.error, token);
            } else {
                if (fs.existsSync(tokenFile)) fs.unlinkSync(tokenFile);
            }
        }

        if (connection === 'open') {
            await handleConnectionOpen(token);
        }

        if (update.qr) {
            QR[token] = await qrcode.toDataURL(update.qr) || undefined;
            SendPusher('apiwa', 'qrcode', { token: token, qr: QR[token], 'update_at': moment().format('YYYY-MM-DD HH:mm:ss') });
        }
    });

    sock[token].ev.on('messages.upsert', async (m) => {
        await handleMessageUpsert(m, token);
    });

    sock[token].ev.on('contacts.upsert', (contacts) => {
        handleContactsUpsert(contacts, token);
    });

    sock[token].ev.on('call', (m) => {
        handleCall(m, token);
    });

    sock[token].ev.on('messages.update', (m) => {
        handleMessagesUpdate(m, token);
    });

    sock[token].ev.on('presence.update', (m) => {
        handlePresenceUpdate(m, token);
    });

    return sock[token];
};

(async () => {
    let token = 'dev';
    await StartSocket(token);
    console.log('Socket started');
})();
