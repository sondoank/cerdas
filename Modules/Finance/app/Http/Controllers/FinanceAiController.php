<?php

namespace Modules\Finance\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\AiTransaction;
use Exception;
use Illuminate\Support\Facades\Auth;

class FinanceAiController extends Controller
{
    /**
     * AI Receipt Scanner using OpenAI GPT-4o-mini Vision
     * Cost: Rp 350
     */
    public function scanReceipt(Request $request)
    {
        try {
            $request->validate([
                'image' => 'required|image|max:5120', // max 5MB
            ]);

            $cost = 350;
            $user = Auth::user();

            if ($user->credit_balance < $cost) {
                return response()->json(['error' => 'Saldo AI tidak mencukupi (Butuh ' . $cost . ' kredit). Silakan top up.'], 402);
            }

            // Deduct balance
            AiTransaction::logAndDeduct($user->id, 'finance_receipt_scanner', $cost, 'AI Receipt Scanner (Keuangan)');

            $imagePath = $request->file('image')->getRealPath();
            $base64Image = base64_encode(file_get_contents($imagePath));
            $mimeType = $request->file('image')->getMimeType();
            $dataUri = "data:{$mimeType};base64,{$base64Image}";

            $apiKey = env('OPENAI_API_KEY');
            if (!$apiKey) {
                throw new Exception('OPENAI_API_KEY belum dikonfigurasi.');
            }

            $response = Http::withToken($apiKey)->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Anda adalah asisten akuntansi cerdas. Tugas Anda mengekstrak informasi dari foto struk belanja, tiket, atau tagihan. Kembalikan HANYA JSON murni (tanpa blok markdown seperti ```json) dengan format pasti: {"date": "YYYY-MM-DD", "amount": 100000, "description": "Nama Toko / Keterangan", "type": "debit" | "credit"}. Jika struk belanja pengeluaran, type adalah "credit". Jika bukti setor masuk, type adalah "debit". Nominal amount HARUS integer tanpa titik.'
                    ],
                    [
                        'role' => 'user',
                        'content' => [
                            [
                                'type' => 'image_url',
                                'image_url' => [
                                    'url' => $dataUri
                                ]
                            ]
                        ]
                    ]
                ],
                'max_tokens' => 300,
            ]);

            if ($response->failed()) {
                throw new Exception('Gagal menghubungi server OpenAI.');
            }

            $content = $response->json('choices.0.message.content');
            // Remove markdown json block if any
            $content = str_replace(['```json', '```'], '', $content);
            $parsed = json_decode(trim($content), true);

            if (!$parsed || !isset($parsed['amount'])) {
                throw new Exception('AI gagal membaca struk dengan jelas. Coba unggah foto yang lebih terang dan jelas.');
            }

            return response()->json([
                'success' => true,
                'data' => $parsed,
                'cost' => $cost
            ]);

        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * AI Financial Advisor
     * Cost: Rp 150
     */
    public function generateInsight(Request $request)
    {
        try {
            $cost = 150;
            $user = Auth::user();

            if ($user->credit_balance < $cost) {
                return response()->json(['error' => 'Saldo AI tidak mencukupi (Butuh ' . $cost . ' kredit). Silakan top up.'], 402);
            }

            $data = $request->validate([
                'totalKas' => 'required|numeric',
                'totalPendapatan' => 'required|numeric',
                'totalPengeluaran' => 'required|numeric',
                'labaRugi' => 'required|numeric',
            ]);

            // Deduct balance
            AiTransaction::logAndDeduct($user->id, 'finance_advisor', $cost, 'AI Financial Advisor (Keuangan)');

            $apiKey = env('OPENAI_API_KEY');
            if (!$apiKey) {
                throw new Exception('OPENAI_API_KEY belum dikonfigurasi.');
            }

            $prompt = "Anda adalah konsultan keuangan profesional untuk pengusaha. Berikut adalah data keuangan bisnis pengguna untuk bulan berjalan:\n";
            $prompt .= "- Total Saldo Kas (Aset): Rp " . number_format($data['totalKas'], 0, ',', '.') . "\n";
            $prompt .= "- Pendapatan Bulan Ini: Rp " . number_format($data['totalPendapatan'], 0, ',', '.') . "\n";
            $prompt .= "- Pengeluaran Bulan Ini: Rp " . number_format($data['totalPengeluaran'], 0, ',', '.') . "\n";
            $prompt .= "- Laba/Rugi Bersih: Rp " . number_format($data['labaRugi'], 0, ',', '.') . "\n\n";
            $prompt .= "Berikan analisis singkat (maksimal 2 kalimat pendek) mengenai kondisi arus kas bulan ini, dan berikan 1 saran bisnis (bullet point) yang tajam. Gunakan bahasa Indonesia yang santai, profesional, dan memotivasi. Dilarang keras menggunakan huruf tebal (bold), miring (italic) atau format Markdown.";

            $response = Http::withToken($apiKey)->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ],
                'max_tokens' => 250,
            ]);

            if ($response->failed()) {
                throw new Exception('Gagal menghubungi server OpenAI.');
            }

            $insight = $response->json('choices.0.message.content');

            return response()->json([
                'success' => true,
                'insight' => trim($insight),
                'cost' => $cost
            ]);

        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * AI Auditor
     * Cost: Rp 350
     */
    public function auditJournals(Request $request)
    {
        try {
            $cost = 350;
            $user = Auth::user();

            if ($user->credit_balance < $cost) {
                return response()->json(['error' => 'Saldo AI tidak mencukupi (Butuh Rp ' . $cost . '). Silakan top up.'], 402);
            }

            $journals = $request->input('journals');
            if (empty($journals)) {
                return response()->json(['error' => 'Tidak ada data jurnal untuk diaudit.'], 400);
            }

            // Deduct balance
            AiTransaction::logAndDeduct($user->id, 'finance_auditor', $cost, 'AI Audit Jurnal (Keuangan)');

            $apiKey = env('OPENAI_API_KEY');
            if (!$apiKey) {
                throw new Exception('OPENAI_API_KEY belum dikonfigurasi.');
            }

            $journalDataStr = json_encode(array_slice($journals, 0, 30)); // Limit to max 30 recent to save tokens

            $prompt = "Anda adalah Auditor Keuangan Profesional yang sangat teliti. Tugas Anda adalah memeriksa daftar transaksi jurnal terbaru berikut untuk mendeteksi anomali, potensi kesalahan pencatatan, transaksi ganda, atau ketidaksesuaian kategori.\n";
            $prompt .= "Data Transaksi (JSON):\n" . $journalDataStr . "\n\n";
            $prompt .= "Berikan laporan audit singkat (maksimal 3 paragraf). Awali dengan menyapa pengguna. Jika Anda menemukan hal mencurigakan (seperti tanggal dan jumlah sama, atau nama deskripsi tidak sesuai dengan kategori akun), sebutkan secara spesifik referensinya (jika ada) dan jelaskan kejanggalannya. Jika semua tampak wajar, berikan konfirmasi bahwa data tampak aman dan rapi. Boleh menggunakan emoticon secukupnya. JANGAN gunakan format tebal/miring markdown (* atau **). Gunakan HTML ringan (<br>, <b>) jika butuh pemformatan, tapi tetap bersih. Gunakan bahasa Indonesia profesional dan ramah.";

            $response = Http::withToken($apiKey)->timeout(45)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ],
                'max_tokens' => 500,
            ]);

            if ($response->failed()) {
                throw new Exception('Gagal menghubungi server OpenAI.');
            }

            $auditReport = $response->json('choices.0.message.content');

            return response()->json([
                'success' => true,
                'auditReport' => trim($auditReport),
                'cost' => $cost
            ]);

        } catch (Exception $e) {
            \Illuminate\Support\Facades\Log::error('AI Audit Error: ' . $e->getMessage() . ' ' . $e->getFile() . ':' . $e->getLine());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function invoiceReminder(Request $request)
    {
        try {
            $user = Auth::user();
            $invoice = $request->input('invoice');
            $tone = $request->input('tone', 'profesional'); 
            
            $cost = 3; 
            if ($user->credit_balance < $cost) {
                return response()->json(['error' => 'Saldo koin tidak mencukupi. Sisa saldo: ' . $user->credit_balance], 400);
            }

            AiTransaction::logAndDeduct($user->id, 'finance_invoice_reminder', $cost, 'AI Invoice Reminder');

            $apiKey = env('OPENAI_API_KEY');
            if (!$apiKey) {
                throw new Exception('OPENAI_API_KEY belum dikonfigurasi.');
            }

            $prompt = "Anda adalah Asisten Penagih Piutang (Debt Collector) yang membantu pengusaha menagih pembayaran. Buatkan satu pesan singkat untuk dikirim via WhatsApp.\n";
            $prompt .= "Informasi Tagihan:\n";
            $prompt .= "- Nama Pelanggan: " . ($invoice['contact_name'] ?? 'Pelanggan') . "\n";
            $prompt .= "- Nomor Tagihan: " . ($invoice['invoice_number'] ?? '-') . "\n";
            $prompt .= "- Tanggal Tagihan: " . ($invoice['invoice_date'] ?? '-') . "\n";
            $prompt .= "- Nominal Belum Dibayar: " . (($invoice['amount'] ?? 0) - ($invoice['paid_amount'] ?? 0)) . " " . ($invoice['currency_code'] ?? 'IDR') . "\n";
            $prompt .= "- Nama Penagih/Perusahaan (Pengirim): " . $user->name . "\n";
            $prompt .= "- Gaya Bahasa: " . strtoupper($tone) . "\n\n";
            $prompt .= "Jika gaya bahasanya RAMAH: gunakan sapaan hangat, emoji tersenyum, dan ingatkan dengan lembut.\n";
            $prompt .= "Jika gaya bahasanya PROFESIONAL: gunakan bahasa formal, sopan, ringkas, dan fokus pada kelancaran administrasi.\n";
            $prompt .= "Jika gaya bahasanya TEGAS: gunakan bahasa formal yang lugas, sebutkan bahwa pembayaran sudah ditunggu, dan berikan kesan urgensi tanpa harus kasar.\n";
            $prompt .= "Hasil hanya pesannya saja, tanpa tanda kutip pembuka/penutup, dan format agar enak dibaca di WA. Pastikan salam penutup langsung mencantumkan Nama Penagih/Perusahaan yang diberikan, JANGAN menggunakan placeholder/kurung siku seperti [Your Name] atau [Your Company].";

            $response = Http::withToken($apiKey)->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [['role' => 'user', 'content' => $prompt]],
                'max_tokens' => 300,
            ]);

            if ($response->failed()) {
                throw new Exception('Gagal menghubungi server OpenAI.');
            }

            $message = $response->json('choices.0.message.content');

            return response()->json([
                'success' => true,
                'message' => trim($message),
                'cost' => $cost
            ]);
        } catch (Exception $e) {
            \Illuminate\Support\Facades\Log::error('AI Reminder Error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function scanInvoice(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:5120',
        ]);

        try {
            $user = Auth::user();
            $cost = 10;
            if ($user->credit_balance < $cost) {
                return response()->json(['error' => 'Saldo koin tidak mencukupi. Sisa: ' . $user->credit_balance], 400);
            }

            $imageFile = $request->file('image');
            $base64Image = base64_encode(file_get_contents($imageFile->getRealPath()));
            $mimeType = $imageFile->getClientMimeType();

            $apiKey = env('OPENAI_API_KEY');
            if (!$apiKey) {
                throw new Exception('OPENAI_API_KEY belum dikonfigurasi.');
            }

            AiTransaction::logAndDeduct($user->id, 'finance_invoice_scan', $cost, 'AI Scan Invoice');

            $prompt = 'Anda adalah sistem OCR canggih. Ekstrak data dari gambar invoice/struk ini menjadi format JSON murni TANPA markdown block. Field yang dibutuhkan: "contact_name" (string, nama toko/supplier), "invoice_date" (YYYY-MM-DD, tanggal tagihan), "invoice_number" (string), "amount" (number, total tagihan numerik tanpa titik/koma ribuan), "description" (string, ringkasan barang/jasa). Jika tidak terbaca, kosongkan nilainya atau isi null.';

            $response = Http::withToken($apiKey)->timeout(60)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => [
                            ['type' => 'text', 'text' => $prompt],
                            ['type' => 'image_url', 'image_url' => ['url' => "data:{$mimeType};base64,{$base64Image}"]]
                        ]
                    ]
                ],
                'max_tokens' => 500,
            ]);

            if ($response->failed()) {
                throw new Exception('Gagal menghubungi server OpenAI.');
            }

            $content = $response->json('choices.0.message.content');
            $content = preg_replace('/```json\s*/', '', $content);
            $content = preg_replace('/```\s*/', '', $content);
            $parsedData = json_decode(trim($content), true);

            if (!$parsedData) {
                throw new Exception('Gagal membaca data dari gambar.');
            }

            return response()->json([
                'success' => true,
                'data' => $parsedData,
                'cost' => $cost
            ]);
        } catch (Exception $e) {
            \Illuminate\Support\Facades\Log::error('AI Scan Invoice Error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function cashflowForecast(Request $request)
    {
        try {
            $user = Auth::user();
            $invoices = $request->input('invoices');
            
            $cost = 5; 
            if ($user->credit_balance < $cost) {
                return response()->json(['error' => 'Saldo koin tidak mencukupi. Sisa: ' . $user->credit_balance], 400);
            }

            AiTransaction::logAndDeduct($user->id, 'finance_cashflow_forecast', $cost, 'AI Cashflow Forecast');

            $apiKey = env('OPENAI_API_KEY');
            if (!$apiKey) {
                throw new Exception('OPENAI_API_KEY belum dikonfigurasi.');
            }

            $unpaidInvoices = array_filter($invoices, function($inv) {
                return in_array(strtolower($inv['status'] ?? ''), ['unpaid', 'partial']);
            });
            $invoiceDataStr = json_encode(array_slice($unpaidInvoices, 0, 40)); 

            $prompt = "Anda adalah Analis Keuangan Profesional (Financial Advisor). Berikut adalah data tagihan Utang (Payable) dan Piutang (Receivable) yang statusnya belum lunas (UNPAID/PARTIAL):\n";
            $prompt .= "Data (JSON):\n" . $invoiceDataStr . "\n\n";
            $prompt .= "Tugas Anda: Berikan analisis prediksi arus kas (cashflow) singkat maksimal 3 paragraf. Bandingkan total potensi kas masuk (Piutang) dan kas keluar (Utang). Apakah ada risiko gagal bayar (utang lebih besar dari piutang, atau ada utang nominal besar)? Berikan saran tindakan prioritas (tagih siapa dulu, atau nego siapa dulu). Gunakan sapaan, bahasa Indonesia profesional, format HTML ringan (<b>, <br>), TANPA format markdown tebal (* atau **), dan sisipkan emoticon secukupnya.";

            $response = Http::withToken($apiKey)->timeout(45)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [['role' => 'user', 'content' => $prompt]],
                'max_tokens' => 500,
            ]);

            if ($response->failed()) {
                throw new Exception('Gagal menghubungi server OpenAI.');
            }

            $forecast = $response->json('choices.0.message.content');

            return response()->json([
                'success' => true,
                'forecast' => trim($forecast),
                'cost' => $cost
            ]);
        } catch (Exception $e) {
            \Illuminate\Support\Facades\Log::error('AI Cashflow Error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // ==========================================
    // AI BANK RECONCILIATION FEATURES
    // ==========================================

    public function scanStatement(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:5120',
        ]);

        try {
            $user = Auth::user();
            $cost = 200;
            if ($user->credit_balance < $cost) {
                return response()->json(['error' => 'Saldo tidak mencukupi (Butuh Rp ' . $cost . ').'], 402);
            }

            AiTransaction::logAndDeduct($user->id, 'finance_recon_scan', $cost, 'AI Scan Mutasi Bank');

            $imageFile = $request->file('image');
            $base64Image = base64_encode(file_get_contents($imageFile->getRealPath()));
            $mimeType = $imageFile->getClientMimeType();

            $prompt = 'Anda adalah asisten akuntansi cerdas. Tugas Anda mengekstrak tabel mutasi rekening bank dari gambar ini. Kembalikan HANYA array JSON murni TANPA markdown block. Format setiap baris: {"date": "YYYY-MM-DD", "description": "keterangan transaksi", "amount": 100000, "type": "debit" | "credit"}. Jika uang masuk ke rekening (kredit bank), type = "credit". Jika uang keluar, type = "debit". Nominal amount HARUS integer tanpa pemisah ribuan. HANYA KEMBALIKAN JSON ARRAY.';

            $dataUri = "data:{$mimeType};base64,{$base64Image}";
            $geminiResponse = \App\Helpers\Gemini::generateContent($user->id, $prompt, "Tolong proses mutasi ini.", $dataUri, $user->name);
            
            $contentStr = $geminiResponse['choices'][0]['message']['content'] ?? '';
            $content = preg_replace('/```json\s*/', '', $contentStr);
            $content = preg_replace('/```\s*/', '', $content);
            $parsedData = json_decode(trim($content), true);

            if (!$parsedData || !is_array($parsedData)) {
                throw new Exception('Gagal membaca mutasi. Pastikan foto jelas dan berisi tabel mutasi bank.');
            }

            $count = 0;
            \Illuminate\Support\Facades\DB::beginTransaction();
            try {
                foreach ($parsedData as $row) {
                    if (!isset($row['date']) || !isset($row['amount'])) continue;
                    
                    \Modules\Finance\Models\FinanceBankStatement::create([
                        'user_id' => $user->id,
                        'transaction_date' => $row['date'],
                        'description' => $row['description'] ?? '-',
                        'amount' => (float)$row['amount'],
                        'type' => strtolower($row['type']) === 'credit' ? 'credit' : 'debit',
                        'status' => 'unmatched'
                    ]);
                    $count++;
                }
                \Illuminate\Support\Facades\DB::commit();
            } catch (Exception $e) {
                \Illuminate\Support\Facades\DB::rollBack();
                throw $e;
            }

            app(\Modules\Finance\Http\Controllers\BankReconciliationController::class)->autoMatch();

            return response()->json([
                'success' => true,
                'message' => "$count baris mutasi berhasil diekstrak dan disimpan.",
            ]);
        } catch (Exception $e) {
            \Illuminate\Support\Facades\Log::error('AI Scan Statement Error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function auditBankRecon()
    {
        try {
            $user = Auth::user();
            $cost = 300;
            if ($user->credit_balance < $cost) {
                return response()->json(['error' => 'Saldo tidak mencukupi (Butuh Rp ' . $cost . ').'], 402);
            }

            $statements = \Modules\Finance\Models\FinanceBankStatement::where('user_id', $user->id)
                ->where('transaction_date', '>=', now()->subDays(30))
                ->orderBy('transaction_date', 'desc')
                ->get();

            if ($statements->isEmpty()) {
                throw new Exception('Belum ada data mutasi bank 30 hari terakhir untuk diaudit.');
            }

            AiTransaction::logAndDeduct($user->id, 'finance_recon_audit', $cost, 'AI Audit Mutasi Bank');

            $dataText = "Mutasi Bank 30 Hari Terakhir:\n";
            foreach ($statements as $stmt) {
                $dataText .= "{$stmt->transaction_date} | {$stmt->type} | Rp {$stmt->amount} | {$stmt->description}\n";
            }

            $prompt = "Anda adalah auditor forensik keuangan. Periksa data mutasi bank berikut dan temukan anomali (misalnya pendebetan ganda di nominal sama persis yang mencurigakan, transfer keluar beruntun, atau aktivitas mencurigakan lainnya). Berikan laporan maksimal 4 poin singkat.\n\n" . $dataText;

            $geminiResponse = \App\Helpers\Gemini::generateContent($user->id, $prompt, "Tolong audit mutasi berikut.", null, $user->name);
            $contentStr = $geminiResponse['choices'][0]['message']['content'] ?? '';

            return response()->json([
                'success' => true,
                'report' => trim($contentStr),
            ]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function smartMatchRecon()
    {
        try {
            $user = Auth::user();
            $cost = 250;
            if ($user->credit_balance < $cost) {
                return response()->json(['error' => 'Saldo tidak mencukupi (Butuh Rp ' . $cost . ').'], 402);
            }

            $unmatchedStatements = \Modules\Finance\Models\FinanceBankStatement::where('user_id', $user->id)->where('status', 'unmatched')->get();
            $unmatchedJournals = \Modules\Finance\Models\FinanceJournal::where('user_id', $user->id)
                ->whereNotIn('id', \Modules\Finance\Models\FinanceBankStatement::whereNotNull('matched_journal_id')->pluck('matched_journal_id'))
                ->with('transactions')
                ->get();

            if ($unmatchedStatements->isEmpty() || $unmatchedJournals->isEmpty()) {
                throw new Exception('Tidak ada cukup data unmatched (Jurnal atau Mutasi) untuk dilakukan Smart Match.');
            }

            AiTransaction::logAndDeduct($user->id, 'finance_recon_smart_match', $cost, 'AI Smart Match Mutasi');

            $stmtText = "Unmatched Statements:\n";
            foreach ($unmatchedStatements as $stmt) {
                $stmtText .= "ID: {$stmt->id} | {$stmt->transaction_date} | {$stmt->type} | Rp {$stmt->amount} | {$stmt->description}\n";
            }

            $journalText = "Unmatched Journals:\n";
            foreach ($unmatchedJournals as $journal) {
                $totalDebit = $journal->transactions->sum('debit');
                $totalCredit = $journal->transactions->sum('kredit');
                $journalText .= "ID: {$journal->id} | {$journal->date} | Debit: Rp {$totalDebit} | Kredit: Rp {$totalCredit} | {$journal->description}\n";
            }

            $prompt = "Anda adalah sistem penjodoh mutasi cerdas. Jodohkan ID Statement dengan ID Journal berdasarkan kemiripan nominal, tanggal yang berdekatan (toleransi 1-3 hari), dan kemiripan keterangan/konteks.\n\n";
            $prompt .= "Ingat aturan: Jika Statement type = 'credit' (uang masuk bank), cari Journal yang memiliki total Debit mirip (Kas bertambah).\n";
            $prompt .= "Jika Statement type = 'debit' (uang keluar bank), cari Journal yang memiliki total Kredit mirip (Kas berkurang).\n\n";
            $prompt .= $stmtText . "\n" . $journalText . "\n\n";
            $prompt .= "Kembalikan HANYA array JSON (tanpa markdown). Format: [{\"statement_id\": 1, \"journal_id\": 5}]";

            $geminiResponse = \App\Helpers\Gemini::generateContent($user->id, $prompt, "Jodohkan mutasi berikut.", null, $user->name);
            $contentStr = $geminiResponse['choices'][0]['message']['content'] ?? '';
            $content = preg_replace('/```json\s*/', '', $contentStr);
            $content = preg_replace('/```\s*/', '', $content);
            $matches = json_decode(trim($content), true);

            if (!$matches || !is_array($matches)) {
                throw new Exception('Gagal melakukan pencocokan cerdas atau tidak ada pasangan yang cocok.');
            }

            $count = 0;
            foreach ($matches as $match) {
                if (isset($match['statement_id']) && isset($match['journal_id'])) {
                    $stmt = \Modules\Finance\Models\FinanceBankStatement::find($match['statement_id']);
                    $journal = \Modules\Finance\Models\FinanceJournal::find($match['journal_id']);
                    if ($stmt && $journal && $stmt->status === 'unmatched') {
                        $stmt->matched_journal_id = $journal->id;
                        $stmt->status = 'matched';
                        $stmt->save();
                        $count++;
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => "$count mutasi berhasil dicocokkan dengan cerdas.",
            ]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function suggestReconJournal(Request $request)
    {
        $request->validate(['recon_id' => 'required']);
        try {
            $user = Auth::user();
            $cost = 150;
            if ($user->credit_balance < $cost) {
                return response()->json(['error' => 'Saldo tidak mencukupi (Butuh Rp ' . $cost . ').'], 402);
            }

            $stmt = \Modules\Finance\Models\FinanceBankStatement::findOrFail($request->recon_id);
            $accounts = \Modules\Finance\Models\FinanceAccount::where('user_id', $user->id)->get();

            AiTransaction::logAndDeduct($user->id, 'finance_recon_suggest', $cost, 'AI Draf Jurnal Mutasi');

            $accText = "";
            foreach ($accounts as $acc) {
                $accText .= "ID: {$acc->id} | {$acc->code} - {$acc->name}\n";
            }

            $prompt = "Buatkan jurnal akuntansi untuk transaksi bank ini:\n";
            $prompt .= "Keterangan Bank: {$stmt->description}\n";
            $prompt .= "Nominal: Rp {$stmt->amount}\n";
            $prompt .= "Tipe: " . ($stmt->type == 'credit' ? 'Uang Masuk ke Bank (Kredit)' : 'Uang Keluar dari Bank (Debit)') . "\n\n";
            $prompt .= "Pilih ID Akun yang paling tepat dari daftar ini:\n" . $accText . "\n\n";
            $prompt .= "Jika Uang Masuk, Bank (ID Akun Kas/Bank) harus di Debit, dan akun lawan di Kredit.\n";
            $prompt .= "Jika Uang Keluar, Bank (ID Akun Kas/Bank) harus di Kredit, dan akun lawan di Debit.\n\n";
            $prompt .= "Kembalikan HANYA JSON murni tanpa markdown dengan format:\n";
            $prompt .= '{"debit_account_id": 1, "credit_account_id": 2, "description": "Deskripsi jurnal yang dirapihkan"}';

            $geminiResponse = \App\Helpers\Gemini::generateContent($user->id, $prompt, "Buatkan jurnal untuk mutasi ini.", null, $user->name);
            $contentStr = $geminiResponse['choices'][0]['message']['content'] ?? '';
            $content = preg_replace('/```json\s*/', '', $contentStr);
            $content = preg_replace('/```\s*/', '', $content);
            $journalData = json_decode(trim($content), true);

            if (!$journalData || !isset($journalData['debit_account_id'])) {
                throw new Exception('Gagal menyusun jurnal.');
            }

            $debitAcc = \Modules\Finance\Models\FinanceAccount::find($journalData['debit_account_id']);
            $creditAcc = \Modules\Finance\Models\FinanceAccount::find($journalData['credit_account_id']);

            $html = "<div class='text-start'>";
            $html .= "<p><strong>Keterangan:</strong> {$journalData['description']}</p>";
            $html .= "<table class='table table-sm'><thead><tr><th>Akun</th><th>Debit</th><th>Kredit</th></tr></thead><tbody>";
            $html .= "<tr><td>{$debitAcc->name}</td><td>Rp " . number_format($stmt->amount, 0, ',', '.') . "</td><td>-</td></tr>";
            $html .= "<tr><td>{$creditAcc->name}</td><td>-</td><td>Rp " . number_format($stmt->amount, 0, ',', '.') . "</td></tr>";
            $html .= "</tbody></table></div>";

            return response()->json([
                'success' => true,
                'suggestion_html' => $html,
                'journal_data' => array_merge($journalData, ['amount' => $stmt->amount, 'date' => $stmt->transaction_date])
            ]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function saveReconJournal(Request $request)
    {
        $request->validate([
            'recon_id' => 'required',
            'journal_data' => 'required|array'
        ]);

        $user = Auth::user();
        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $data = $request->journal_data;
            $stmt = \Modules\Finance\Models\FinanceBankStatement::findOrFail($request->recon_id);

            $journal = \Modules\Finance\Models\FinanceJournal::create([
                'user_id' => $user->id,
                'date' => $data['date'],
                'reference_number' => 'AI-' . strtoupper(uniqid()),
                'description' => $data['description'],
                'approval_status' => 'draft'
            ]);

            \Modules\Finance\Models\FinanceTransaction::create([
                'journal_id' => $journal->id,
                'account_id' => $data['debit_account_id'],
                'debit' => $data['amount'],
                'kredit' => 0
            ]);

            \Modules\Finance\Models\FinanceTransaction::create([
                'journal_id' => $journal->id,
                'account_id' => $data['credit_account_id'],
                'debit' => 0,
                'kredit' => $data['amount']
            ]);

            $journal->approval_status = 'approved';
            $journal->save();

            $stmt->matched_journal_id = $journal->id;
            $stmt->status = 'matched';
            $stmt->save();

            \Illuminate\Support\Facades\DB::commit();

            return redirect()->back()->with('success', 'Jurnal berhasil dibuat dan dicocokkan.');
        } catch (Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Gagal menyimpan jurnal: ' . $e->getMessage()]);
        }
    }
}
