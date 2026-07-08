<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 14px; color: #333; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, 0.15); }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px; border-bottom: 2px solid #0f766e; padding-bottom: 20px; }
        .company-details { text-align: left; }
        .invoice-details { text-align: right; }
        .company-name { font-size: 24px; font-weight: bold; color: #0f766e; }
        .title { font-size: 32px; font-weight: bold; color: #333; margin-bottom: 5px; text-transform: uppercase; }
        .info-table { width: 100%; margin-bottom: 30px; }
        .info-table td { padding: 5px; vertical-align: top; }
        .table-items { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .table-items th { background: #0f766e; color: white; padding: 10px; text-align: left; }
        .table-items td { border-bottom: 1px solid #eee; padding: 10px; }
        .totals { width: 100%; text-align: right; margin-bottom: 30px; }
        .totals td { padding: 5px 10px; }
        .totals-row.grand-total { font-weight: bold; font-size: 18px; color: #0f766e; border-top: 2px solid #0f766e; }
        .payments { margin-top: 30px; }
        .payments table { width: 100%; border-collapse: collapse; font-size: 12px; }
        .payments th { background: #f8fafc; border-bottom: 1px solid #cbd5e1; padding: 8px; text-align: left; color: #475569; }
        .payments td { border-bottom: 1px solid #f1f5f9; padding: 8px; }
        .footer { margin-top: 50px; text-align: center; color: #64748b; font-size: 12px; border-top: 1px solid #e2e8f0; padding-top: 20px; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 12px; text-transform: uppercase; }
        .bg-success { background-color: #10b981; color: white; }
        .bg-warning { background-color: #f59e0b; color: white; }
        .bg-danger { background-color: #ef4444; color: white; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table width="100%" style="border-bottom: 2px solid #0f766e; padding-bottom: 20px; margin-bottom: 30px;">
            <tr>
                <td width="50%" valign="top">
                    <div class="company-name">{{ $merchant->name ?? 'Perusahaan' }}</div>
                    <div>{{ $merchant->email ?? '' }}</div>
                    <div>{{ $merchant->phone ?? '' }}</div>
                </td>
                <td width="50%" align="right" valign="top">
                    <div class="title">{{ $invoice->type === 'payable' ? 'Tagihan Utang' : 'Faktur (Invoice)' }}</div>
                    <div><strong>No. Tagihan:</strong> {{ $invoice->invoice_number }}</div>
                    <div><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</div>
                    @if($invoice->due_date)
                    <div><strong>Jatuh Tempo:</strong> {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}</div>
                    @endif
                    <div style="margin-top: 10px;">
                        @if($invoice->status == 'paid')
                            <span class="badge bg-success">LUNAS</span>
                        @elseif($invoice->status == 'partial')
                            <span class="badge bg-warning">BAYAR SEBAGIAN</span>
                        @else
                            <span class="badge bg-danger">BELUM BAYAR</span>
                        @endif
                    </div>
                </td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td width="50%">
                    <strong>Kepada:</strong><br>
                    <span style="font-size: 18px;">{{ $invoice->contact_name }}</span>
                </td>
            </tr>
        </table>

        <table class="table-items">
            <thead>
                <tr>
                    <th>Deskripsi Tagihan</th>
                    <th align="right">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $invoice->description ?? 'Tagihan ' . ($invoice->type === 'payable' ? 'Utang' : 'Piutang') }}</td>
                    <td align="right">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <table class="totals" align="right" style="width: 50%;">
            <tr>
                <td><strong>Subtotal:</strong></td>
                <td>Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Telah Dibayar:</strong></td>
                <td>Rp {{ number_format($invoice->paid_amount, 0, ',', '.') }}</td>
            </tr>
            <tr class="totals-row grand-total">
                <td><strong>Sisa Tagihan:</strong></td>
                <td>Rp {{ number_format($invoice->amount - $invoice->paid_amount, 0, ',', '.') }}</td>
            </tr>
        </table>
        <div style="clear: both;"></div>

        @if($payments->count() > 0)
        <div class="payments">
            <h4 style="color: #0f766e; margin-bottom: 10px;">Riwayat Pembayaran</h4>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Metode Bayar</th>
                        <th>Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $pay)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($pay->payment_date)->format('d M Y') }}</td>
                        <td>{{ strtoupper($pay->payment_method) }}</td>
                        <td>Rp {{ number_format($pay->amount, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <div class="footer">
            Dokumen ini dicetak otomatis oleh Sistem ERP AiWhat dan sah secara digital tanpa stempel.
            <br>Terima kasih atas kepercayaan Anda.
        </div>
    </div>
</body>
</html>
