<?php
$file = '/www/wwwroot/aiwhat.in/aiweb/resources/views/alur-ekosistem.blade.php';
$content = file_get_contents($file);

// Find the end of the <nav> block
$navEndPos = strpos($content, '</nav>');
if ($navEndPos === false) {
    die("Could not find </nav>");
}
$navEndPos += 6; // include </nav>

// Find the start of the <footer> block
$footerStartPos = strpos($content, '<footer');
if ($footerStartPos === false) {
    die("Could not find <footer");
}

$headerAndNav = substr($content, 0, $navEndPos);
$footerAndBottom = substr($content, $footerStartPos);

$newBody = <<<HTML

    <!-- Interactive Ecosystem Flowchart Section -->
    <section class="pt-32 pb-24 relative overflow-hidden bg-bgDark1 min-h-screen">
        <!-- Background Effects -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[800px] bg-primaryColor/5 blur-[150px] rounded-full pointer-events-none"></div>
        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-blue-500/5 blur-[120px] rounded-full pointer-events-none"></div>
        
        <div class="content-container relative z-10">
            <!-- Header -->
            <div class="text-center mb-16 fade-in">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primaryColor/10 border border-primaryColor/20 text-primaryColor font-semibold text-sm mb-6">
                    <i class="fas fa-project-diagram"></i> Interactive Journey
                </div>
                <h1 class="text-4xl md:text-5xl font-black text-white mb-6">
                    Perjalanan <span class="text-transparent bg-clip-text bg-gradient-to-r from-primaryColor to-orange-400">Data Bisnis</span> Anda
                </h1>
                <p class="text-secondaryText text-lg max-w-3xl mx-auto">
                    Lihat bagaimana 15+ modul AiWhat bekerja secara harmonis, mulai dari menarik prospek hingga mencetak laporan keuangan secara otomatis.
                </p>
            </div>

            <!-- Flowchart Container -->
            <div class="relative max-w-6xl mx-auto p-4 md:p-12 rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl shadow-2xl overflow-hidden fade-in delay-200">
                
                <!-- Mermaid Graph -->
                <div class="mermaid w-full flex justify-center text-white overflow-x-auto">
                    graph TD
                    %% Styles
                    classDef default fill:rgba(255,255,255,0.05),stroke:rgba(255,255,255,0.1),stroke-width:1px,color:#fff,rx:10px,ry:10px;
                    classDef sdm fill:rgba(236,72,153,0.1),stroke:#ec4899,stroke-width:2px,color:#fbcfe8,rx:10px,ry:10px;
                    classDef marketing fill:rgba(59,130,246,0.1),stroke:#3b82f6,stroke-width:2px,color:#bfdbfe,rx:10px,ry:10px;
                    classDef sales fill:rgba(251,191,36,0.1),stroke:#fbbf24,stroke-width:2px,color:#fef08a,rx:10px,ry:10px;
                    classDef ops fill:rgba(34,197,94,0.1),stroke:#22c55e,stroke-width:2px,color:#bbf7d0,rx:10px,ry:10px;
                    classDef hub fill:rgba(168,85,247,0.15),stroke:#a855f7,stroke-width:3px,color:#fff,rx:15px,ry:15px;

                    %% Nodes
                    subgraph SDM ["Manajemen SDM (Internal)"]
                        A1[Karyawan Datang] --> A2(Absensi GPS/Finger)
                        A2 --> A3(Sistem HRD)
                        A3 -->|Payroll| A4(Gaji Karyawan)
                    end
                    class A2,A3,A4 sdm;

                    subgraph Marketing ["Akuisisi & Traffic (Eksternal)"]
                        M1(Data Prospect & Ext) -->|Scraping Lead| M2(Social Automator & SEO)
                        M2 -->|Menarik Pengunjung| M3(Landing Page Pro)
                    end
                    class M1,M2,M3 marketing;

                    subgraph Sales ["Penjualan & Customer Service"]
                        M3 -->|Klik Tombol WA| S1(CRM WhatsApp)
                        S1 -->|Disambut oleh| S2{AI CS Automator}
                        S2 -->|Tanya-tanya| S1
                        S2 -->|Deal Beli| S3(Toko Pintar)
                        S4(Marketplace Sync) -->|Order Masuk| S2
                    end
                    class S1,S2,S3,S4 sales;

                    subgraph Operasional ["Operasional & Keuangan"]
                        S3 -->|Pembayaran Sukses| O1(Inventory / Gudang)
                        O1 -->|Stok Terpotong| O2(POS Kasir)
                        O2 -->|Validasi| O3(Akuntansi Terpadu)
                        A4 -.->|Beban Gaji| O3
                    end
                    class O1,O2,O3 ops;
                    class S2 hub;
                </div>
            </div>
            
            <div class="text-center mt-12 fade-in delay-300">
                <a href="https://wa.me/628112663637" target="_blank" class="contained-button h-16 px-10 text-lg btn-glow rounded-full inline-flex items-center gap-3">
                    Bangun Ekosistem Anda Sekarang <i class="fas fa-rocket"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Import Mermaid JS -->
    <script src="https://cdn.jsdelivr.net/npm/mermaid/dist/mermaid.min.js"></script>
    <script>
        mermaid.initialize({ 
            startOnLoad: true, 
            theme: 'dark',
            securityLevel: 'loose',
            flowchart: { curve: 'basis' }
        });
    </script>

HTML;

$finalContent = $headerAndNav . "\n" . $newBody . "\n" . $footerAndBottom;
file_put_contents($file, $finalContent);
echo "Successfully created alur-ekosistem.blade.php body.\n";

