<?php
$file = '/www/wwwroot/aiwhat.in/aiweb/resources/views/alur-ekosistem.blade.php';
$content = file_get_contents($file);

// Find nav end and footer start
$navEnd = strpos($content, '</nav>');
$navEnd = strpos($content, "\n", $navEnd) + 1;

$footerStart = strpos($content, '<footer');

$header = substr($content, 0, $navEnd);
$footer = substr($content, $footerStart);

$body = <<<'HTML'

    <!-- ========== ECOSYSTEM JOURNEY ========== -->
    <section id="ecosystem-journey" style="background: linear-gradient(180deg, #080b14 0%, #0d1117 50%, #080b14 100%); padding: 110px 0 70px; position: relative; overflow: hidden;">
        <!-- Ambient glow -->
        <div style="position:absolute;top:0;left:50%;transform:translateX(-50%);width:600px;height:600px;background:radial-gradient(circle,rgba(251,191,36,0.04),transparent 70%);pointer-events:none;"></div>

        <div style="max-width:960px;margin:0 auto;padding:0 24px;position:relative;z-index:2;">

            <!-- Page Title -->
            <div style="text-align:center;margin-bottom:60px;">
                <div style="display:inline-flex;align-items:center;gap:8px;padding:8px 20px;border-radius:99px;background:rgba(251,191,36,0.07);border:1px solid rgba(251,191,36,0.18);color:#fbbf24;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;margin-bottom:18px;">
                    <i class="fas fa-project-diagram"></i> Alur Ekosistem AiWhat
                </div>
                <h1 style="font-family:'Outfit',sans-serif;font-size:clamp(26px,5vw,44px);font-weight:900;color:#fff;margin:0 0 14px;line-height:1.2;">
                    Perjalanan <span style="background:linear-gradient(135deg,#fbbf24,#f97316);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">Data Bisnis</span> Anda
                </h1>
                <p style="color:#64748b;font-size:15px;max-width:600px;margin:0 auto;line-height:1.7;">
                    Dari karyawan absen pagi hingga laporan keuangan otomatis tercetak — semua terhubung dalam satu ekosistem.
                </p>
            </div>

            <!-- ====== TIMELINE ====== -->
            <div class="tl-wrapper">

                <!-- The glowing center line -->
                <div class="tl-line"></div>

                <!-- ── STEP 1 ── -->
                <div class="tl-item tl-left">
                    <div class="tl-dot" style="--c:#ec4899;"></div>
                    <div class="tl-card" style="--c:#ec4899;">
                        <div class="tl-step">FASE INTERNAL</div>
                        <div class="tl-card-title"><i class="fas fa-fingerprint" style="color:#ec4899;margin-right:8px;"></i> Absensi & HRD</div>
                        <div class="tl-card-body">
                            <div class="tl-flow-row">
                                <span class="tl-chip" style="--c:#ec4899;">🚶 Karyawan Datang</span>
                                <span class="tl-arrow">→</span>
                                <span class="tl-chip" style="--c:#ec4899;">📍 Absensi GPS</span>
                                <span class="tl-arrow">→</span>
                                <span class="tl-chip" style="--c:#ec4899;">👔 Sistem HRD</span>
                                <span class="tl-arrow">→</span>
                                <span class="tl-chip" style="--c:#ec4899;">💰 Payroll</span>
                            </div>
                            <p class="tl-note">Kehadiran tercatat otomatis → Gaji dihitung berdasarkan kehadiran → Data gaji masuk ke Akuntansi</p>
                        </div>
                    </div>
                </div>

                <!-- ── STEP 2 ── -->
                <div class="tl-item tl-right">
                    <div class="tl-dot" style="--c:#3b82f6;"></div>
                    <div class="tl-card" style="--c:#3b82f6;">
                        <div class="tl-step">FASE 1 — AKUISISI</div>
                        <div class="tl-card-title"><i class="fas fa-bullseye" style="color:#3b82f6;margin-right:8px;"></i> Cari Prospek & Traffic</div>
                        <div class="tl-card-body">
                            <div class="tl-flow-row">
                                <span class="tl-chip" style="--c:#3b82f6;">🔍 Data Prospect</span>
                                <span class="tl-arrow">→</span>
                                <span class="tl-chip" style="--c:#3b82f6;">📱 Social Automator</span>
                                <span class="tl-arrow">→</span>
                                <span class="tl-chip" style="--c:#3b82f6;">🌐 Landing Page</span>
                            </div>
                            <p class="tl-note">Scraping leads dari internet → Auto-posting ke sosmed & dominasi SEO → Pengunjung masuk ke landing page</p>
                        </div>
                    </div>
                </div>

                <!-- ── STEP 3 ── -->
                <div class="tl-item tl-left">
                    <div class="tl-dot" style="--c:#fbbf24;"></div>
                    <div class="tl-card" style="--c:#fbbf24;">
                        <div class="tl-step">FASE 2 — PENJUALAN</div>
                        <div class="tl-card-title"><i class="fas fa-brain" style="color:#a855f7;margin-right:8px;"></i> AI CS & Toko Pintar</div>
                        <div class="tl-card-body">
                            <div class="tl-flow-row">
                                <span class="tl-chip" style="--c:#22c55e;">💬 CRM WhatsApp</span>
                                <span class="tl-arrow">→</span>
                                <span class="tl-chip tl-chip-hub" style="--c:#a855f7;">🧠 AI CS Automator</span>
                                <span class="tl-arrow">→</span>
                                <span class="tl-chip" style="--c:#fbbf24;">🛒 Toko Pintar</span>
                            </div>
                            <p class="tl-note">Pengunjung klik WA → AI membalas otomatis (bisa baca gambar & voice!) → Pelanggan checkout & bayar</p>
                            <div style="margin-top:10px;padding:8px 14px;border-radius:10px;background:rgba(251,191,36,0.06);border:1px solid rgba(251,191,36,0.1);display:inline-flex;align-items:center;gap:8px;">
                                <i class="fas fa-store" style="color:#fbbf24;font-size:12px;"></i>
                                <span style="color:#94a3b8;font-size:11px;"><b style="color:#fde68a;">Marketplace Sync</b> — Order dari Tokopedia, OLX & Kaskus juga masuk ke AI</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── STEP 4 ── -->
                <div class="tl-item tl-right">
                    <div class="tl-dot" style="--c:#22c55e;"></div>
                    <div class="tl-card" style="--c:#22c55e;">
                        <div class="tl-step">FASE 3 — OPERASIONAL</div>
                        <div class="tl-card-title"><i class="fas fa-chart-line" style="color:#22c55e;margin-right:8px;"></i> Inventory → Kasir → Akuntansi</div>
                        <div class="tl-card-body">
                            <div class="tl-flow-row">
                                <span class="tl-chip" style="--c:#22c55e;">📦 Inventory</span>
                                <span class="tl-arrow">→</span>
                                <span class="tl-chip" style="--c:#22c55e;">🧾 POS Kasir</span>
                                <span class="tl-arrow">→</span>
                                <span class="tl-chip tl-chip-final" style="--c:#22c55e;">📊 Akuntansi</span>
                            </div>
                            <p class="tl-note">Stok terpotong otomatis → Struk tercetak → Neraca, laba/rugi & arus kas siap! <b style="color:#86efac;">✓ Semua data terhubung.</b></p>
                        </div>
                    </div>
                </div>

            </div>
            <!-- end timeline -->

            <!-- Summary -->
            <div style="margin-top:50px;padding:28px;border-radius:20px;text-align:center;background:linear-gradient(135deg,rgba(168,85,247,0.05),rgba(251,191,36,0.05));border:1px solid rgba(255,255,255,0.05);">
                <p style="color:#fff;font-size:17px;font-weight:800;margin:0 0 8px;">🚀 Semua Terjadi <span style="color:#fbbf24;">Otomatis</span> — Bahkan Saat Anda Tidur!</p>
                <p style="color:#64748b;font-size:13px;margin:0;line-height:1.6;">Karyawan absen → Leads masuk → AI membalas → Checkout → Stok berkurang → Laporan keuangan siap cetak.<br><b style="color:#fbbf24;">Itulah kekuatan AiWhat Ecosystem.</b></p>
            </div>

            <!-- CTA -->
            <div style="text-align:center;margin-top:36px;">
                <a href="https://wa.me/628112663637" target="_blank" class="contained-button" style="height:52px;padding:0 36px;font-size:15px;border-radius:99px;display:inline-flex;align-items:center;gap:10px;">
                    Bangun Ekosistem Anda Sekarang <i class="fas fa-rocket"></i>
                </a>
            </div>
        </div>
    </section>

    <style>
    /* ===== TIMELINE CORE ===== */
    .tl-wrapper {
        position: relative;
        padding: 10px 0;
    }
    .tl-line {
        position: absolute;
        left: 50%;
        top: 0;
        bottom: 0;
        width: 3px;
        background: linear-gradient(180deg, #ec4899, #3b82f6, #fbbf24, #22c55e);
        opacity: 0.25;
        transform: translateX(-50%);
        border-radius: 2px;
    }

    /* Timeline Item */
    .tl-item {
        position: relative;
        width: 50%;
        padding: 0 40px 50px;
        box-sizing: border-box;
    }
    .tl-left { margin-right: 50%; text-align: right; }
    .tl-right { margin-left: 50%; text-align: left; }

    /* Dot on the line */
    .tl-dot {
        position: absolute;
        top: 6px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: var(--c);
        box-shadow: 0 0 12px var(--c), 0 0 30px color-mix(in srgb, var(--c) 30%, transparent);
        z-index: 3;
    }
    .tl-left .tl-dot { right: -48px; }
    .tl-right .tl-dot { left: -48px; }

    /* Card */
    .tl-card {
        background: rgba(255,255,255,0.025);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 18px;
        padding: 22px 24px;
        text-align: left;
        transition: all 0.4s ease;
        position: relative;
    }
    .tl-card:hover {
        background: rgba(255,255,255,0.045);
        border-color: color-mix(in srgb, var(--c) 30%, transparent);
        transform: translateY(-3px);
        box-shadow: 0 12px 30px -8px rgba(0,0,0,0.4);
    }

    .tl-step {
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--c);
        margin-bottom: 6px;
        opacity: 0.8;
    }
    .tl-card-title {
        color: #fff !important;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
    }
    .tl-card-body { }

    /* Flow chips */
    .tl-flow-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        margin-bottom: 10px;
    }
    .tl-chip {
        display: inline-flex;
        align-items: center;
        padding: 6px 14px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        color: #e2e8f0;
        background: color-mix(in srgb, var(--c) 8%, transparent);
        border: 1px solid color-mix(in srgb, var(--c) 15%, transparent);
        white-space: nowrap;
    }
    .tl-chip-hub {
        background: rgba(168,85,247,0.12) !important;
        border-color: rgba(168,85,247,0.3) !important;
        box-shadow: 0 0 15px rgba(168,85,247,0.1);
        color: #e9d5ff !important;
        font-weight: 700;
    }
    .tl-chip-final {
        background: rgba(34,197,94,0.12) !important;
        border-color: rgba(34,197,94,0.3) !important;
        box-shadow: 0 0 15px rgba(34,197,94,0.08);
        color: #bbf7d0 !important;
        font-weight: 700;
    }
    .tl-arrow {
        color: rgba(255,255,255,0.15);
        font-size: 14px;
        font-weight: 700;
    }
    .tl-note {
        color: #64748b !important;
        font-size: 12px;
        line-height: 1.6;
        margin: 0;
    }

    /* ===== MOBILE ===== */
    @media (max-width: 768px) {
        .tl-line {
            left: 20px;
        }
        .tl-item {
            width: 100%;
            margin-left: 0 !important;
            margin-right: 0 !important;
            padding: 0 0 36px 52px;
            text-align: left;
        }
        .tl-left .tl-dot,
        .tl-right .tl-dot {
            left: 12px;
            right: auto;
        }
        .tl-card {
            padding: 18px 16px;
        }
        .tl-card-title {
            font-size: 14px;
        }
        .tl-flow-row {
            gap: 5px;
        }
        .tl-chip {
            font-size: 11px;
            padding: 5px 10px;
        }
    }
    </style>

HTML;

file_put_contents($file, $header . $body . "\n" . $footer);
echo "Successfully rebuilt alur-ekosistem.blade.php with timeline design.\n";
echo "New file size: " . strlen($header . $body . "\n" . $footer) . " bytes\n";
