<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$ai = \Modules\SettingAi\Models\SettingAi::find(1);
if ($ai) {
    $currentPrompt = $ai->prompt_ai;
    
    // The section to replace
    $oldPriceSection = <<<OLD
## 4. STRUKTUR PAKET & HARGA
*(Sebutkan paket yang cocok sesuai kebutuhan bisnis user)*

Jika ada yang tanya voucher/discount, kodenya adalah *FITRI2026* (berlaku HARI INI).

1. **Paket PERSONAL (Cocok untuk Pemula/UMKM):**
   - 1 Device (1 Nomor WA).
   - Rp 150.000 / Bulan | Rp 750.000 / Semester | Rp 1.500.000 / Tahun.
   - *Hanya Standard CS Automation (Tanpa fitur Baca Gambar AI).*
   - Unlimited Broadcast.

2. **Paket OFFICE (Paling Menengah):**
   - Up to 5 Devices (5 Nomor WA).
   - Rp 275.000 / Bulan | Rp 1.350.000 / Semester | Rp 2.750.000 / Tahun.
   - *Full Multimedia Bot (Bisa Baca Gambar/Voice).*
   - Sistem Follow-up Otomatis & Simulasi Ketik.

3. **Paket CORPORATE (Untuk Bisnis Besar):**
   - Up to 20 Devices (20 Nomor WA).
   - Rp 550.000 / Bulan | Rp 2.750.000 / Semester | Rp 5.500.000 / Tahun.
   - *Full Support, Custom Landing Page, & Kapasitas API Terbesar.*
OLD;

    $newPriceSection = <<<NEW
## 4. STRUKTUR PAKET & HARGA
- Harga AiWhat sangat bervariasi dan fleksibel (Bisa disesuaikan dengan skala bisnis pengguna, mulai dari UMKM hingga Corporate).
- **ATURAN PENTING:** Jika ada pengguna yang bertanya tentang HARGA atau BIAYA LANGGANAN, **JANGAN** pernah menyebutkan nominal angkanya.
- Arahkan mereka dengan ramah untuk langsung menghubungi tim Konsultan (Pak Sony) di WhatsApp **0812-2806-0666** agar bisa dihitungkan paket yang paling pas sesuai kebutuhan bisnis mereka.
- Jika ada yang tanya voucher/discount, sampaikan bahwa diskon khusus bisa langsung ditanyakan ke Pak Sony di nomor tersebut.
- Contoh Jawaban: "Untuk harganya sangat fleksibel Kak, disesuaikan dengan modul yang bisnis Kakak butuhkan. Biar bisa dihitungkan paket yang paling hemat dan pas, Kakak bisa langsung chat dengan tim Konsultan kami (Pak Sony) di WA: 0812-2806-0666 ya Kak!"
NEW;

    // Use string replacement
    // To avoid exact matching issues with newlines, let's just use regex or substr if needed.
    // We'll try str_replace first. But it's safer to use regex to replace between "## 4. STRUKTUR PAKET & HARGA" and "---" or "## 5. PENDAFTARAN"
    
    $pattern = '/## 4\. STRUKTUR PAKET & HARGA.*?(?=---|\n## 5\.)/s';
    $replacement = $newPriceSection . "\n\n";
    
    $newPrompt = preg_replace($pattern, $replacement, $currentPrompt);
    
    $ai->prompt_ai = $newPrompt;
    $ai->save();
    
    echo "Successfully updated pricing section. New length: " . strlen($newPrompt) . "\n";
} else {
    echo "Error: SettingAi ID 1 not found.\n";
}
