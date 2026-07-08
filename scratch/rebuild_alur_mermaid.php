<?php
$file = '/www/wwwroot/aiwhat.in/aiweb/resources/views/alur-ekosistem.blade.php';
$content = file_get_contents($file);

$navEnd = strpos($content, '</nav>');
$navEnd = strpos($content, "\n", $navEnd) + 1;
$footerStart = strpos($content, '<footer');

$header = substr($content, 0, $navEnd);
$footer = substr($content, $footerStart);

$body = <<<'HTML'

    <!-- ========== ECOSYSTEM JOURNEY (MERMAID STYLE) ========== -->
    <section id="ecosystem-journey" style="background: #e9e7dc; padding: 100px 0 70px; min-height: 100vh;">
        <div style="max-width:1200px;margin:0 auto;padding:0 24px;position:relative;">

            <!-- Page Title -->
            <div style="margin-bottom:40px;">
                <h1 style="font-family:'Outfit',sans-serif;font-size:clamp(32px,5vw,54px);font-weight:900;color:#2c402c;margin:0 0 10px;line-height:1.1;">
                    AiWhat Ecosystem<br>Flowchart
                </h1>
                <div style="display:inline-block;background:#d46128;color:white;padding:8px 24px;border-radius:99px;font-weight:700;font-size:20px;margin-top:10px;">
                    Flowchart
                </div>
            </div>

            <!-- Flowchart Container -->
            <div style="background:transparent; padding:20px; border-radius:20px; overflow-x:auto;">
                @verbatim
                <div class="mermaid" style="display:flex; justify-content:center;">
                    graph LR
                    %% Style Definitions to match the uploaded image
                    classDef default fill:#375e38,color:#fff,stroke:none,rx:12px,ry:12px,font-family:'Inter',sans-serif,font-weight:600,font-size:14px;
                    classDef diamond fill:#d46128,color:#fff,stroke:none,font-weight:bold,shape:diamond;
                    classDef circle fill:#375e38,color:#fff,stroke:none,shape:circle;
                    classDef endNode fill:#d46128,color:#fff,stroke:none,font-weight:bold,shape:diamond;

                    START{"START"}:::diamond
                    END_NODE{"END"}:::endNode
                    REPEAT(("Repeat<br>Order")):::circle

                    %% Branch 1: Marketing / External
                    START -->|External| M1["Data Prospect<br>& Extension"]
                    M1 --> M2["Social Automator<br>& SEO"]
                    M2 --> M3["Landing Page<br>Builder"]
                    
                    %% Branch 2: HR / Internal
                    START -->|Internal| H1["Karyawan<br>Datang"]
                    H1 --> H2["Absensi GPS<br>& Finger"]
                    H2 --> H3["Sistem HRD"]
                    H3 --> H4["Payroll<br>Otomatis"]

                    %% Sales / AI Hub
                    M3 -->|Klik WA| S1["CRM WhatsApp"]
                    S1 --> S2["AI CS Automator"]
                    S2 -.->|Tanya Jawab| S1
                    S4["Marketplace<br>Sync"] -->|Order| S2
                    S2 -->|Deal| S3["Toko Pintar"]
                    
                    %% Operations Merge
                    S3 --> O1["Inventory<br>Gudang"]
                    O1 --> O2["POS Kasir"]
                    O2 --> O3["Akuntansi<br>Terpadu"]
                    
                    H4 -->|Data Gaji| O3
                    
                    O3 --> REPEAT
                    REPEAT --> START
                    O3 --> END_NODE
                </div>
                @endverbatim
            </div>
            
            <div style="text-align:center; margin-top:50px;">
                <a href="https://wa.me/628112663637" target="_blank" style="background:#d46128;color:white;padding:16px 40px;border-radius:99px;font-weight:bold;font-size:18px;text-decoration:none;display:inline-block;box-shadow:0 10px 20px rgba(212,97,40,0.3);">
                    Bangun Ekosistem Anda Sekarang
                </a>
            </div>

        </div>
    </section>

    <!-- Import Mermaid JS -->
    <script src="https://cdn.jsdelivr.net/npm/mermaid@10.6.1/dist/mermaid.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            mermaid.initialize({ 
                startOnLoad: true, 
                theme: 'base',
                themeVariables: {
                    lineColor: '#2c402c',
                    textColor: '#fff',
                    fontFamily: 'Inter, sans-serif'
                },
                flowchart: { 
                    curve: 'stepAfter',
                    nodeSpacing: 70,
                    rankSpacing: 100,
                    padding: 20
                },
                securityLevel: 'loose'
            });
        });
    </script>
HTML;

file_put_contents($file, $header . $body . "\n" . $footer);
echo "Successfully rebuilt alur-ekosistem.blade.php with mermaid flowchart.\n";
