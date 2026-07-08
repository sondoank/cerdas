require("dotenv").config();
const express = require("express");
const app = express();
const port = 3131;
const bodyParser = require("body-parser");
const pusher = require("pusher-js");
const {
    start,
    SendMessage,
    CekWhatsapp,
    sendText,
    destroy,
    sendImage,
} = require("./lib");
const { createTable, getAllSessions, deleteLogs } = require("./mysql");
// cors
app.use((req, res, next) => {
    res.header("Access-Control-Allow-Origin", "*");
    res.header(
        "Access-Control-Allow-Headers",
        "Origin, X-Requested-With, Content-Type, Accept"
    );
    next();
});

app.use(bodyParser.json());
app.use(bodyParser.urlencoded({ extended: true }));

app.use(express.static("public"));

app.get("/", (req, res) => {
    res.sendFile(__dirname + "/index.html");
});
// start
app.get("/start", async (req, res) => {
    const { token } = req.query;
    // toke required
    if (!token) return res.status(400).send("token required");
    const result = await start(token);
    // console.log(result);
    res.send(result);
});

app.post("/message", async (req, res) => {
    try {
        const { token, phone, data } = req.body;
        // required token, phone, data
        if (!token || !phone || !data)
            return res.status(400).send("token, phone, data required");
        const result = await SendMessage(token, phone, data);
        // console.log('masuk bre', result);
        res.send(result);
    } catch (error) {
        console.log(error);
        res.status(500).send({ status: "error", message: error.message });
    }
});

app.post("/send-text", async (req, res) => {
    try {
        const { token, phone, text } = req.body;
        const result = await sendText(token, phone, text);
        res.send(result);
    } catch (error) {
        console.error(error);
        res.status(500).send({ status: "error", message: error.message });
    }
});

app.post("/send-image", async (req, res) => {
    const { token, phone, image, text } = req.body;
    const result = await sendImage(token, phone, image, text);
    res.send(result);
});

app.post("/cek", async (req, res) => {
    const { token, phone } = req.body;
    const result = await CekWhatsapp(token, phone);
    res.send(result);
});

app.post("/logout", async (req, res) => {
    // cek token
    console.log(req.body, req.query);
    try {
        const token = req.body.token || req.query.token;
        const result = await destroy(token);
        res.send(result);
    } catch (error) {
        console.error(error);
        res.status(500).send({ status: "error", message: error.message });
    }
});

app.listen(port, async () => {
    // create table
    await createTable();
    // deleteLogs
    await deleteLogs();
    // DELETE SESSIONS <> ONLINE
    // get all sessions and restore session
    const sessions = await getAllSessions("ONLINE");
    // console.log('sessions', sessions);
    sessions.forEach(async (session) => {
        await start(session.token);
    });
    console.log(`Server started on port http://127.0.0.1:${port}`);
});
