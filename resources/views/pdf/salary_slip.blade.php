<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Slip Gaji - {{ $employee->name }}</title>
    <style>
        @page { margin: 15mm 12mm 12mm 12mm; }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 11px; color: #333; margin: 0; padding: 0; }
        .header { text-align: center; border-bottom: 2px solid {{ $theme_color }}; padding-bottom: 6px; margin-bottom: 10px; }
        .company-name { font-size: 17px; font-weight: bold; color: {{ $theme_color }}; margin-bottom: 2px; }
        .document-title { font-size: 14px; font-weight: bold; text-transform: uppercase; color: #475569; letter-spacing: 1.5px; margin-top: 6px; }
        .period { color: #64748b; font-size: 11px; margin-top: 2px; }
        
        .row { width: 100%; clear: both; margin-bottom: 8px; }
        .col-half { width: 48%; float: left; }
        .col-half-right { width: 48%; float: right; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        th { text-align: left; padding: 4px 6px; border-bottom: 1px solid #e2e8f0; color: #475569; font-size: 10px; }
        td { padding: 3px 6px; border-bottom: 1px solid #f1f5f9; font-size: 11px; }
        .amount { text-align: right; }
        .subtotal-row td { border-top: 1.5px solid #e2e8f0; font-weight: bold; border-bottom: none; }
        
        .section-title { font-weight: bold; color: {{ $theme_color }}; font-size: 12px; margin-bottom: 4px; border-bottom: 1px solid #e2e8f0; padding-bottom: 3px; margin-top: 6px; }
        
        .total-box { background-color: #f8fafc; border: 1.5px solid #cbd5e1; padding: 8px 12px; text-align: right; margin-top: 10px; border-radius: 6px; }
        .total-box .label { font-size: 12px; color: #475569; display: inline-block; margin-right: 15px; }
        .total-box .value { font-size: 18px; font-weight: bold; color: #0f172a; display: inline-block; }
        
        .footer { position: fixed; bottom: 0; left: 0; right: 0; text-align: center; font-size: 9px; color: #94a3b8; padding: 0 12mm; }
        .signature-area { margin-top: 20px; width: 100%; }
        .signature-box { width: 180px; float: right; text-align: center; font-size: 11px; }
        .signature-line { border-bottom: 1px solid #333; margin-top: 40px; margin-bottom: 3px; }
        .clearfix::after { content: ""; clear: both; display: table; }
    </style>
</head>
<body>
    <div class="header">
        <table style="width: 100%; border-bottom: 2px double {{ $theme_color ?? '#2563eb' }}; padding-bottom: 8px; margin-bottom: 8px;">
            <tr>
                @if(!empty($company_logo))
                <td style="width: 60px; vertical-align: top; text-align: left; padding-right: 10px;">
                    <img src="{{ $company_logo }}" alt="Logo" style="max-width: 55px; max-height: 55px;">
                </td>
                @endif
                <td style="vertical-align: top; {{ empty($company_logo) ? 'text-align: center;' : 'text-align: left;' }}">
                    <div class="company-name">{{ $company_name ?? 'AiWhat Official' }}</div>
                    @if(!empty($kop_surat))
                        <div style="font-size: 10px; color: #334155; white-space: pre-line; line-height: 1.3;">{{ $kop_surat }}</div>
                    @endif
                </td>
            </tr>
        </table>
        
        <table style="width: 100%; margin-bottom: 6px; border: none;">
            <tr>
                <td style="text-align: center; border: none; padding: 0;">
                    <div class="document-title">SLIP GAJI KARYAWAN</div>
                    <div class="period">Periode: {{ $period }}</div>
                </td>
            </tr>
            <tr>
                <td style="text-align: right; border: none; padding: 0;">
                    <span style="font-size: 9px; color: #64748b; font-family: monospace;">No. Dokumen: {{ $doc_number ?? '-' }}</span>
                </td>
            </tr>
        </table>
    </div>

    <div class="row clearfix">
        <div class="col-half">
            <table style="width: 100%;">
                <tr><td style="width: 35%; padding: 2px 0; border: none; color: #64748b; font-size: 10px;">Nama</td><td style="border: none; padding: 2px 0; font-weight: bold; font-size: 11px;">: {{ $employee->name }}</td></tr>
                <tr><td style="padding: 2px 0; border: none; color: #64748b; font-size: 10px;">{{ $nip_label ?? 'ID / NIK' }}</td><td style="border: none; padding: 2px 0; font-size: 11px;">: {{ $employee->employee_id_number ?: '-' }}</td></tr>
            </table>
        </div>
        <div class="col-half-right">
            <table style="width: 100%;">
                <tr><td style="width: 35%; padding: 2px 0; border: none; color: #64748b; font-size: 10px;">Departemen</td><td style="border: none; padding: 2px 0; font-size: 11px;">: {{ $employee->department_or_class ?: '-' }}</td></tr>
                <tr><td style="padding: 2px 0; border: none; color: #64748b; font-size: 10px;">Jabatan</td><td style="border: none; padding: 2px 0; font-size: 11px;">: {{ $employee->position ?: '-' }}</td></tr>
            </table>
        </div>
    </div>

    @php
        $totLembur = (isset($show_components['lembur']) && $show_components['lembur']) ? $upah_lembur : 0;
        $totBonusPos = (isset($show_components['bonus_kpi']) && $show_components['bonus_kpi'] && $bonus_amount > 0) ? $bonus_amount : 0;
        $totBonusNeg = (isset($show_components['bonus_kpi']) && $show_components['bonus_kpi'] && $bonus_amount < 0) ? abs($bonus_amount) : 0;
        $totTelat = (isset($show_components['denda_telat']) && $show_components['denda_telat']) ? $denda_telat : 0;
        $totMangkir = (isset($show_components['denda_mangkir']) && $show_components['denda_mangkir']) ? $denda_mangkir : 0;
        $totBpjsKes = (isset($show_components['bpjs_kes']) && $show_components['bpjs_kes'] && isset($bpjs_kes)) ? $bpjs_kes : 0;
        $totBpjsTk = (isset($show_components['bpjs_tk']) && $show_components['bpjs_tk'] && isset($bpjs_tk)) ? $bpjs_tk : 0;
        
        $totCustomEarning = 0;
        $totCustomDeduction = 0;
        $customComponents = collect($employee->custom_salary_components ?? []);
        $customEarnings = $customComponents->where('type', 'earning');
        $customDeductions = $customComponents->where('type', 'deduction');
        
        foreach($customEarnings as $c) $totCustomEarning += $c['amount'];
        foreach($customDeductions as $c) $totCustomDeduction += $c['amount'];
    @endphp

    <div class="section-title">A. PENDAPATAN</div>
    <table>
        <tr>
            <th>Keterangan</th>
            <th class="amount">Nominal</th>
        </tr>
        <tr>
            <td>Gaji Pokok</td>
            <td class="amount">Rp {{ number_format($gaji_pokok, 0, ',', '.') }}</td>
        </tr>
        @if(isset($show_components['lembur']) && $show_components['lembur'])
        <tr>
            <td>Upah Lembur ({{ $overtime_hours }} Jam)</td>
            <td class="amount">Rp {{ number_format($upah_lembur, 0, ',', '.') }}</td>
        </tr>
        @endif
        @if(isset($show_components['bonus_kpi']) && $show_components['bonus_kpi'] && $bonus_amount > 0)
        <tr>
            <td>Bonus / Tambahan KPI ({{ $bonus_pct }}%)</td>
            <td class="amount">Rp {{ number_format($bonus_amount, 0, ',', '.') }}</td>
        </tr>
        @endif
        @foreach($customEarnings as $earning)
        <tr>
            <td>{{ $earning['name'] }}</td>
            <td class="amount">Rp {{ number_format($earning['amount'], 0, ',', '.') }}</td>
        </tr>
        @endforeach
        <tr class="subtotal-row">
            <td>Total Pendapatan</td>
            <td class="amount">Rp {{ number_format($gaji_pokok + $totLembur + $totBonusPos + $totCustomEarning, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="section-title">B. POTONGAN</div>
    <table>
        <tr>
            <th>Keterangan</th>
            <th class="amount">Nominal</th>
        </tr>
        @if(isset($show_components['denda_telat']) && $show_components['denda_telat'])
        <tr>
            <td>Denda Terlambat ({{ $late_min }} Menit)</td>
            <td class="amount">Rp {{ number_format($denda_telat, 0, ',', '.') }}</td>
        </tr>
        @endif
        @if(isset($show_components['denda_mangkir']) && $show_components['denda_mangkir'])
        <tr>
            <td>Denda Mangkir / Alpha ({{ $alpha_days }} Hari)</td>
            <td class="amount">Rp {{ number_format($denda_mangkir, 0, ',', '.') }}</td>
        </tr>
        @endif
        @if(isset($show_components['bonus_kpi']) && $show_components['bonus_kpi'] && $bonus_amount < 0)
        <tr>
            <td>Potongan Penalti KPI</td>
            <td class="amount">Rp {{ number_format(abs($bonus_amount), 0, ',', '.') }}</td>
        </tr>
        @endif
        @if(isset($show_components['bpjs_kes']) && $show_components['bpjs_kes'] && isset($bpjs_kes) && $bpjs_kes > 0)
        <tr>
            <td>Iuran BPJS Kesehatan ({{ $bpjs_kes_pct ?? 1 }}%)</td>
            <td class="amount">Rp {{ number_format($bpjs_kes, 0, ',', '.') }}</td>
        </tr>
        @endif
        @if(isset($show_components['bpjs_tk']) && $show_components['bpjs_tk'] && isset($bpjs_tk) && $bpjs_tk > 0)
        <tr>
            <td>Iuran BPJS Ketenagakerjaan ({{ $bpjs_tk_pct ?? 2 }}%)</td>
            <td class="amount">Rp {{ number_format($bpjs_tk, 0, ',', '.') }}</td>
        </tr>
        @endif
        @foreach($customDeductions as $deduction)
        <tr>
            <td>{{ $deduction['name'] }}</td>
            <td class="amount">Rp {{ number_format($deduction['amount'], 0, ',', '.') }}</td>
        </tr>
        @endforeach
        <tr class="subtotal-row">
            <td>Total Potongan</td>
            <td class="amount">Rp {{ number_format($totTelat + $totMangkir + $totBonusNeg + $totBpjsKes + $totBpjsTk + $totCustomDeduction, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="total-box">
        <div class="label">PENERIMAAN BERSIH (TAKE HOME PAY)</div>
        <div class="value">Rp {{ number_format($clean_salary, 0, ',', '.') }}</div>
    </div>

    <div class="signature-area clearfix">
        <div class="signature-box">
            <div>Mengetahui,</div>
            <div><strong>{{ $signature_name }}</strong></div>
            <div class="signature-line"></div>
            <div>{{ date('d M Y') }}</div>
        </div>
    </div>

    <div class="footer">
        {{ $footer_text }}
    </div>
</body>
</html>
