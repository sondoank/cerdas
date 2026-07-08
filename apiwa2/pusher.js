const Pusher = require("pusher");

const pusher = new Pusher({
    appId: "2001031",
    key: "1a263dc627f63a02720a",
    secret: "bb6bab0c7802d69f97d5",
    cluster: "ap1",
    useTLS: true
});

// pusher.trigger("apiwa", "qrcode", {
//     message: "hello world"
// });

async function SendPusher(channel, event, data) {
    try {
        // coba compres data
        data = JSON.parse(JSON.stringify(data));
        // cek data allowed maximum (10240 bytes) jika leibih dari 10240 bytes maka return false
        let byteSize = Buffer.byteLength(JSON.stringify(data), 'utf8');
        if (byteSize > 10240) {
            return false;
        }
        pusher.trigger(channel, event, data);
        return true;
    } catch (error) {
        console.log('Error send pusher', error);
        return false;
    }
}

module.exports = {
    SendPusher
}
