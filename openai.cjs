require('dotenv').config();
const express = require('express');
const fs = require('fs');
const { OpenAI } = require("openai");

const app = express();
app.use(express.json());

// Inisialisasi OpenAI API
const openai = new OpenAI(process.env.OPENAI_API_KEY);

// Muat prompt dari file
// let prompts = JSON.parse(fs.readFileSync('prompt.json', 'utf-8'));

app.get('/', (req, res) => {
    res.send('Hello World!')
});
// Objek untuk menyimpan konteks percakapan per pengguna
let userSessions = {};

// Endpoint untuk mendapatkan respons dari OpenAI
app.post('/chat', async (req, res) => {
    const { userId, userMessage, prompt, newSession } = req.body;

    // Pastikan userId disediakan
    if (!userId) {
        return res.status(400).json({ error: "userId tidak boleh kosong." });
    }

    // userMessage tidak boleh kosong
    if (!userMessage) {
        return res.status(400).json({ error: "userMessage tidak boleh kosong." });
    }

    // Pilih prompt sesuai konteks
    const systemPrompt = prompt || "Anda adalah Asisten Virtual dari web aiwhat. Anda dapat membantu pengguna dengan pertanyaan apa pun yang mereka miliki tentang produk kami. \n\nPengguna: Saya ingin tahu lebih banyak tentang produk Anda. \nAsisten: Produk kami adalah solusi yang sempurna untuk kebutuhan bisnis Anda. Apakah Anda memiliki pertanyaan spesifik tentang produk kami?";

    // Inisialisasi sesi pengguna jika belum ada
    if (!userSessions[userId]) {
        userSessions[userId] = [];
    }

    // Jika newSession bernilai true, reset sesi pengguna
    if (newSession) {
        userSessions[userId] = [];
    }

    // Tambahkan pesan pengguna ke konteks
    userSessions[userId].push({ role: "user", content: userMessage });

    try {
        const response = await openai.chat.completions.create({
            model: "gpt-4o-mini",
            messages: [
                { role: "system", content: systemPrompt },
                ...userSessions[userId],
            ],
        });
        console.log(response);
        // Ambil respons dari OpenAI
        const responseMessage = response.choices[0].message.content;

        // Simpan respons ke konteks percakapan
        userSessions[userId].push({ role: "assistant", content: responseMessage });

        res.json(responseMessage);
    } catch (error) {
        console.error("Error:", error);
        res.status(500).json({
            error: "Terjadi kesalahan saat memproses permintaan.",
        });
    }
});

// Endpoint untuk mengupdate prompt
app.post('/update-prompt', (req, res) => {
    const { context, newPrompt } = req.body;

    // Update prompt di memori dan file
    prompts[context] = newPrompt;
    fs.writeFileSync('prompt.json', JSON.stringify(prompts, null, 2));

    res.json({
        message: `Prompt untuk konteks '${context}' berhasil diperbarui.`,
    });
});

// Menjalankan server
app.listen(process.env.PORT, () => {
    console.log(`Server berjalan di http://localhost:${process.env.PORT}`);
});
