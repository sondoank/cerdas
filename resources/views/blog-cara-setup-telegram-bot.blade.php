@extends('layouts.master')
@section('title', 'Cara Setup Bot Telegram di AiWhat - Panduan Lengkap 2026')
@section('meta_description', 'Panduan lengkap cara menghubungkan bot Telegram ke AiWhat untuk posting otomatis ke channel Telegram. Mudah, cepat, dan gratis!')
@section('meta_keywords', 'telegram bot, setup telegram, aiwhat telegram, bot telegram indonesia, posting otomatis telegram')
@section('og_image')

@endsection

@section('schema_markup')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "Cara Setup Bot Telegram di AiWhat - Panduan Lengkap 2026",
  "description": "Panduan lengkap cara menghubungkan bot Telegram ke AiWhat untuk posting otomatis ke channel Telegram. Mudah, cepat, dan gratis!",
  "image": "",
  "author": {
    "@type": "Organization",
    "name": "AiWhat"
  },
  "publisher": {
    "@type": "Organization",
    "name": "AiWhat",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ asset('assets/img/new-logo-aiwhat.png') }}"
    }
  }
}
</script>
@endsection

@section('content')
<div class="pt-32 pb-20 bg-white dark:bg-bgDark2 transition-colors duration-300">
    <div class="content-container">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-12">
                <a href="{{ url('/blog') }}" class="inline-flex items-center gap-2 text-primaryColor font-bold text-sm mb-6 hover:gap-3 transition-all">
                    <i class="fas fa-arrow-left"></i> Kembali ke Blog
                </a>
                <h1 class="text-3xl md:text-5xl font-black mb-6 text-bgDark1 dark:text-white leading-tight">
                    Cara Setup Bot Telegram di AiWhat
                </h1>
                <p class="text-secondaryText text-lg md:text-xl">
                    Panduan Lengkap: Dari Buat Bot Sampai Posting Otomatis
                </p>
            </div>

            <!-- Content -->
            <div class="prose prose-lg dark:prose-invert max-w-none">
                <style>
                    /* Tailwind Prose Overrides for Blog */
                    .prose img { border-radius: 1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; object-fit: cover; margin-bottom: 2rem; }
                    .prose h2 { color: var(--tw-prose-headings); font-weight: 800; font-size: 1.8rem; margin-top: 3rem; margin-bottom: 1.5rem; }
                    .prose h3 { color: var(--tw-prose-headings); font-weight: 700; font-size: 1.4rem; }
                    .prose p { color: var(--tw-prose-body); line-height: 1.8; text-align: justify; margin-bottom: 1.5rem; }
                    .prose ul, .prose ol { margin-bottom: 1.5rem; }
                    .prose li { margin-bottom: 0.5rem; }
                    .highlight-box { background: rgba(251, 191, 36, 0.1); border-left: 4px solid #fbbf24; padding: 1.5rem; border-radius: 0.5rem; margin: 2rem 0; }
                    .highlight-box h5 { color: #d97706; font-weight: 700; margin-bottom: 0.5rem; font-size: 1.1rem; }
                    .highlight-box p { margin: 0; font-size: 0.95rem; text-align: left; }
                    .card.bg-light { background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255,255,255,0.1); padding: 2rem; border-radius: 1rem; margin-top: 3rem; }
                    .light .card.bg-light { background: #f8fafc; border: 1px solid #e2e8f0; }
                    .card.bg-light h5 { color: #6366f1; font-weight: 700; margin-bottom: 1rem; font-size: 1.25rem; }
                </style>
                
        

        <p class="lead fw-bold">
            Ingin posting konten ke Telegram Channel secara otomatis? Dengan AiWhat, Anda bisa menghubungkan bot Telegram dan mulai posting dalam 5 menit!
        </p>

        <p>
            Telegram adalah platform messaging yang sangat populer dengan lebih dari 700 juta pengguna aktif. Dengan bot Telegram, Anda bisa mengotomatisasi posting konten ke channel, mengirim notifikasi, dan banyak lagi. Mari kita mulai!
        </p>

        <h2>📋 Yang Anda Butuhkan</h2>
        <ul>
            <li>Akun Telegram (Desktop atau Mobile)</li>
            <li>Akun AiWhat (daftar gratis di <a href="{{ url('/') }}">aiwhat.in</a>)</li>
            <li>5 menit waktu Anda</li>
        </ul>

        <h2>🤖 Langkah 1: Membuat Bot via BotFather</h2>
        
        <div class="step-box">
            <h3>1.1 Buka BotFather</h3>
            <p>BotFather adalah bot resmi Telegram untuk membuat dan mengelola bot.</p>
            <ol>
                <li>Buka aplikasi <strong>Telegram</strong></li>
                <li>Cari <code>@BotFather</code> di search bar</li>
                <li>Klik <strong>Start</strong> atau kirim <code>/start</code></li>
            </ol>
        </div>

        <div class="step-box">
            <h3>1.2 Buat Bot Baru</h3>
            <ol>
                <li>Kirim perintah: <code>/newbot</code></li>
                <li>BotFather akan meminta <strong>nama bot</strong> (contoh: <code>AiWhat Updates</code>)</li>
                <li>Lalu BotFather minta <strong>username bot</strong> yang harus diakhiri dengan <code>bot</code> atau <code>_bot</code></li>
            </ol>
            <p class="mb-0"><strong>Contoh username yang benar:</strong></p>
            <ul>
                <li>✅ <code>aiwhat_bot</code></li>
                <li>✅ <code>AiWhatUpdates_bot</code></li>
                <li>❌ <code>aiwhat</code> (harus ada "bot")</li>
                <li>❌ <code>my-bot</code> (tidak boleh pakai "-")</li>
            </ul>
        </div>

        <div class="step-box">
            <h3>1.3 Copy Token Bot</h3>
            <p>Setelah bot berhasil dibuat, BotFather akan memberikan <strong>Token</strong> seperti ini:</p>
            
            <img src="{{ asset('storage/brain/telegram_botfather_blur_strong_1768620608133.png') }}" class="img-fluid screenshot d-block mx-auto" style="max-width: 500px; width: 100%;" alt="BotFather Token">
            
            <div class="warning-box mt-3">
                <strong><i class="fas fa-exclamation-triangle"></i> PENTING:</strong> Token ini adalah "kunci" untuk mengontrol bot Anda. <strong>Jangan bagikan</strong> ke orang lain!
            </div>
            
            <p><strong>Copy seluruh token</strong> (format: <code>123456789:ABCdefGHIjklMNOpqrsTUVwxyz</code>)</p>
        </div>

        <h2>🔗 Langkah 2: Menghubungkan Bot ke AiWhat</h2>

        <div class="step-box">
            <h3>2.1 Buka Halaman Akun</h3>
            <ol>
                <li>Login ke <strong>AiWhat</strong> (<a href="{{ url('/') }}">aiwhat.in</a>)</li>
                <li>Buka menu <strong>Social Media Management</strong></li>
                <li>Klik <strong>Pengaturan Akun</strong></li>
            </ol>
        </div>

        <div class="step-box">
            <h3>2.2 Hubungkan Telegram</h3>
            <ol>
                <li>Di bagian <strong>"Hubungkan Akun Baru"</strong>, klik card <strong>Telegram</strong> (icon biru)</li>
                <li>Modal <strong>"Hubungkan Bot Telegram"</strong> akan muncul dengan panduan step-by-step</li>
                <li><strong>Paste</strong> token yang Anda copy dari BotFather di Step 3</li>
                <li>(Opsional) Isi <strong>Channel/Group ID</strong> jika sudah tahu (bisa diisi nanti)</li>
                <li>Klik tombol <strong>"Hubungkan Bot"</strong> (hijau)</li>
            </ol>
        </div>

        <div class="success-box">
            <h3>✅ Bot Berhasil Terhubung!</h3>
            <p>Jika berhasil, Anda akan melihat bot Telegram muncul di tabel "Akun Terhubung":</p>
            
            <img src="{{ asset('storage/brain/accounts_telegram_final.png') }}" class="img-fluid screenshot d-block mx-auto" style="max-width: 500px; width: 100%;" alt="Bot Telegram Terhubung">
            
            <p class="mb-0"><small><i class="fas fa-info-circle"></i> Bot Telegram <strong>AiWhat_in</strong> sudah terhubung dengan status "Valid sampai" (hijau). Semua akun Facebook di-blur untuk privasi.</small></p>
        </div>

        <h2>📢 Langkah 3: Membuat Channel Telegram</h2>

        <div class="step-box">
            <h3>3.1 Buat Channel Baru</h3>
            <ol>
                <li>Buka aplikasi <strong>Telegram</strong></li>
                <li>Klik <strong>Menu</strong> (☰) → <strong>New Channel</strong></li>
                <li>Isi informasi channel:
                    <ul>
                        <li><strong>Channel name</strong>: Nama channel Anda</li>
                        <li><strong>Description</strong>: Deskripsi channel (opsional)</li>
                    </ul>
                </li>
                <li>Pilih <strong>Public</strong> atau <strong>Private</strong>:
                    <ul>
                        <li><strong>Public</strong>: Punya username (contoh: <code>@aiwhat_updates</code>)</li>
                        <li><strong>Private</strong>: Hanya bisa diakses via invite link</li>
                    </ul>
                </li>
            </ol>
        </div>

        <h2>👥 Langkah 4: Menambahkan Bot ke Channel</h2>

        <div class="step-box">
            <h3>4.1 Tambahkan Bot sebagai Admin</h3>
            <ol>
                <li>Buka <strong>Channel</strong> yang sudah Anda buat</li>
                <li>Klik <strong>Channel Info</strong> (icon ⓘ atau nama channel)</li>
                <li>Klik <strong>Administrators</strong> → <strong>Add Administrator</strong></li>
                <li>Cari bot Anda (contoh: <code>@aiwhat_bot</code>)</li>
                <li>Klik bot → Centang permission <strong>Post Messages</strong> (wajib)</li>
                <li>Klik <strong>Save</strong></li>
            </ol>
        </div>

        <div class="step-box">
            <h3>4.2 Update Channel ID di AiWhat</h3>
            <ol>
                <li>Kembali ke AiWhat: <strong>Pengaturan Akun</strong></li>
                <li>Cari bot Telegram yang sudah terhubung</li>
                <li>Klik <strong>Edit</strong> atau <strong>Update Channel</strong></li>
                <li>Masukkan <strong>Channel ID/Username</strong>:
                    <ul>
                        <li>Public: <code>@aiwhat_updates</code></li>
                        <li>Private: <code>-1001234567890</code></li>
                    </ul>
                </li>
                <li>Klik <strong>Simpan</strong></li>
            </ol>
        </div>

        <h2>🚀 Langkah 5: Posting Konten dari AiWhat</h2>

        <div class="step-box">
            <h3>5.1 Buat Postingan Baru</h3>
            <ol>
                <li>Buka menu <strong>Buat Postingan</strong></li>
                <li>Pilih platform <strong>Telegram</strong> (centang checkbox)</li>
                <li>Pilih <strong>bot</strong> yang sudah terhubung</li>
                <li>Tulis <strong>caption</strong> dan upload <strong>media</strong> (opsional)</li>
                <li>Klik <strong>Post Now</strong> atau <strong>Schedule</strong></li>
            </ol>
        </div>

        <div class="success-box">
            <h3>🎉 Selamat! Postingan Berhasil!</h3>
            <p>Buka Channel Telegram Anda dan cek apakah postingan sudah muncul. Di AiWhat, status post akan berubah menjadi <strong>"Posted"</strong> (hijau).</p>
        </div>

        <h2>❓ Troubleshooting</h2>

        <div class="warning-box">
            <h3>Error: "Token bot tidak valid"</h3>
            <p><strong>Solusi:</strong></p>
            <ul>
                <li>Copy ulang token dari BotFather</li>
                <li>Pastikan tidak ada spasi di awal/akhir</li>
                <li>Jika masih error, buat bot baru</li>
            </ul>
        </div>

        <div class="warning-box">
            <h3>Error: "Failed to post to Telegram"</h3>
            <p><strong>Solusi:</strong></p>
            <ul>
                <li>Pastikan bot sudah jadi <strong>Admin</strong> di channel</li>
                <li>Cek permission bot (harus bisa post messages)</li>
                <li>Verifikasi Channel ID:
                    <ul>
                        <li>Public: harus pakai <code>@</code> (contoh: <code>@aiwhat_updates</code>)</li>
                        <li>Private: harus angka negatif (contoh: <code>-1001234567890</code>)</li>
                    </ul>
                </li>
            </ul>
        </div>

        <div class="cta-box">
            <h3>Siap Mulai Posting Otomatis ke Telegram?</h3>
            <p>Daftar AiWhat sekarang dan nikmati fitur posting otomatis ke berbagai platform social media!</p>
            <a href="{{ url('/') }}#harga" class="btn btn-light btn-lg rounded-pill fw-bold">Coba AiWhat Gratis</a>
        </div>

        <div class="related-links">
            <h4>📖 Artikel Terkait Lainnya:</h4>
            <ul class="list-unstyled">
                <li class="mb-2"><i class="fas fa-link text-primary"></i> <a href="{{ url('/blog/5-cara-meningkatkan-penjualan-whatsapp') }}" class="text-decoration-none fw-bold">5 Cara Meningkatkan Penjualan dengan WhatsApp</a></li>
                <li class="mb-2"><i class="fas fa-link text-primary"></i> <a href="{{ url('/blog/apa-itu-crm-whatsapp-dan-manfaatnya') }}" class="text-decoration-none fw-bold">Apa itu CRM WhatsApp dan Manfaatnya?</a></li>
                <li class="mb-2"><i class="fas fa-link text-primary"></i> <a href="{{ url('/blog/anti-blokir-whatsapp-bisnis') }}" class="text-decoration-none fw-bold">Cara Menghindari WhatsApp Terblokir</a></li>
            </ul>
        </div>
    
            </div>
            
            <!-- Call to Action -->
            <div class="mt-16 p-8 bg-gradient-to-br from-primaryColor/20 to-blue-500/20 rounded-2xl border border-white/10 text-center fade-in">
                <h3 class="text-2xl font-bold mb-4 text-bgDark1 dark:text-white">Siap Mengotomasi Bisnis Anda?</h3>
                <p class="text-secondaryText mb-6">Mulai gunakan Ekosistem AiWhat hari ini dan nikmati kemudahan mengelola ratusan prospek secara otomatis.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="https://aiwhat.in/register" class="contained-button h-12 px-8 text-sm">Coba Gratis Sekarang</a>
                    <a href="{{ url('/aiwhat-crm') }}" class="outlined-button h-12 px-8 text-sm">Pelajari AiWhat CRM</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
