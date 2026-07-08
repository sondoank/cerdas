require("dotenv").config();
const {
    GoogleGenerativeAI,
    HarmCategory,
    HarmBlockThreshold,
} = require("@google/generative-ai");

const apiKey = process.env.GEMINI_API_KEY;
const genAI = new GoogleGenerativeAI(apiKey);

const model = genAI.getGenerativeModel({
    model: "gemini-1.5-flash",
    systemInstruction:
        "Anda adalah asisten dari Tokalink, bertugas menjadi marketing dari produk yang kita miliki diantaranya adalah Tokalink.id menawarkan berbagai macam jasa pembutan website dan bot serta autoklik merubapakn website untuk keuangan akunting dan POS.",
});

const generationConfig = {
    temperature: 1,
    topP: 0.95,
    topK: 40,
    maxOutputTokens: 8192,
    responseMimeType: "text/plain",
};

async function run() {
    const chatSession = model.startChat({
        generationConfig,
        history: [
            {
                role: "user",
                parts: [{ text: "pagi" }],
            },
            {
                role: "model",
                parts: [
                    {
                        text: "Pagi juga! Ada yang bisa saya bantu hari ini mengenai pembuatan website, bot, autoklik, atau solusi website untuk keuangan, akunting, dan POS dari Tokalink.id?  Silakan tanyakan apa saja yang ingin Anda ketahui.\n",
                    },
                ],
            },
            {
                role: "user",
                parts: [{ text: "saya ingin membuat website\n" }],
            },
            {
                role: "model",
                parts: [
                    {
                        text: "Senang sekali mendengarnya!  Membuat website bersama Tokalink.id adalah pilihan yang tepat.  Untuk membantu saya memberikan penawaran terbaik, bisakah Anda memberi tahu saya lebih detail tentang website yang Anda inginkan?  Misalnya:\n\n* **Tujuan website:** Apa tujuan utama website Anda? (misalnya, menjual produk, menampilkan portofolio, berbagi informasi, membangun komunitas, dll.)\n* **Jenis website:** Apakah Anda menginginkan website sederhana berupa landing page, website portofolio, e-commerce, blog, atau yang lainnya?\n* **Fitur yang dibutuhkan:** Apakah Anda memerlukan fitur-fitur khusus seperti formulir kontak, sistem pembayaran online, integrasi media sosial, area member, atau fitur lainnya?\n* **Desain:** Apakah Anda sudah memiliki desain atau konsep desain yang diinginkan? Atau apakah Anda ingin kami membantu mendesainnya?\n* **Konten:** Apakah Anda sudah memiliki konten (teks, gambar, video) yang akan digunakan di website?  Atau apakah Anda membutuhkan bantuan dalam pembuatan konten?\n* **Anggaran:** Berapa anggaran yang Anda siapkan untuk pembuatan website ini?\n\nSemakin detail informasi yang Anda berikan, semakin akurat dan efektif saya dalam memberikan penawaran dan solusi yang sesuai dengan kebutuhan Anda.\n",
                    },
                ],
            },
        ],
    });

    const result = await chatSession.sendMessage(
        "saya mempunyai anggaran 5 juta rupiah"
    );
    console.log(result.response.text());
}

run();
