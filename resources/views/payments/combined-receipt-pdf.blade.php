<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Combined Receipt — {{ $student->name }}</title>
    <style>
        @page { margin: 0; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9px; color: #111827; margin: 0; }

        .header-band { background-color: #0f1e3d; width: 100%; }
        .header-band td { padding: 12px 20px; vertical-align: middle; }
        .logo { height: 44px; }
        .company-name { color: #ffffff; font-size: 15px; font-weight: bold; }
        .company-tagline { color: #d4af37; font-size: 7px; letter-spacing: 2px; margin-top: 2px; }
        .gold-bar { height: 5px; background-color: #c9a227; }

        .content { padding: 16px 20px 10px; }

        .title-block td { vertical-align: top; }
        .doc-title { font-size: 20px; font-weight: bold; color: #0f1e3d; }
        .doc-subtitle { font-size: 8px; color: #6b7280; margin-top: 2px; }
        .receipt-badge { border: 1px solid #c9a227; border-radius: 10px; padding: 4px 10px; font-size: 8px; color: #0f1e3d; }

        .info-box { background-color: #f3f4f6; border-radius: 6px; margin-top: 12px; width: 100%; }
        .info-box td { padding: 7px 14px; font-size: 9px; }
        .info-box .label { font-weight: bold; color: #0f1e3d; width: 70px; }

        .section-ribbon { background-color: #c9a227; color: #0f1e3d; font-weight: bold; font-size: 8px; letter-spacing: 1px; text-transform: uppercase; padding: 5px 10px; border-radius: 4px; margin-top: 14px; }

        table.data { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.data th { background-color: #0f1e3d; color: #ffffff; text-transform: uppercase; font-size: 7px; padding: 6px 8px; text-align: left; }
        table.data td { padding: 6px 8px; font-size: 9px; border-bottom: 1px solid #e5e7eb; }
        table.data tr.odd td { background-color: #f7f7f9; }
        .text-right { text-align: right; }

        table.grand-total { width: 100%; border-collapse: collapse; margin-top: 0; }
        table.grand-total td { padding: 8px 12px; font-weight: bold; font-size: 11px; }
        .gt-label { background-color: #d4af37; color: #0f1e3d; }
        .gt-amount { background-color: #0f1e3d; color: #ffffff; text-align: right; }

        .warning-box { margin-top: 14px; background-color: #fde8e8; border-radius: 6px; text-align: center; font-size: 8px; font-weight: bold; color: #b91c1c; padding: 8px; }

        table.signatures { width: 100%; margin-top: 22px; }
        .signature-image { height: 28px; }
        .signatures td { border: none; border-top: 1px solid #9ca3af; padding-top: 3px; font-size: 8px; color: #6b7280; text-align: center; }
        .signatures .name { font-weight: bold; color: #111827; }

        .footer-band { background-color: #0f1e3d; color: #ffffff; font-size: 7px; width: 100%; margin-top: 18px; }
        .footer-band td { padding: 8px 20px; }
        .footer-tagline { color: #d4af37; font-style: italic; text-align: right; }
    </style>
</head>
<body>
    <table class="header-band" cellpadding="0" cellspacing="0">
        <tr>
            @if ($logoDataUri ?? null)
                <td width="60"><img class="logo" src="{{ $logoDataUri }}"></td>
            @endif
            <td>
                <div class="company-name">{{ strtoupper($settings->company_name ?: 'Classic Driving School & Son Nigeria Limited') }}</div>
                @if ($settings->tagline)
                    <div class="company-tagline">{{ strtoupper($settings->tagline) }}</div>
                @endif
            </td>
        </tr>
    </table>
    <div class="gold-bar"></div>

    <div class="content">
        <table class="title-block" cellpadding="0" cellspacing="0" width="100%">
            <tr>
                <td>
                    <div class="doc-title">PAYMENT RECEIPT</div>
                    <div class="doc-subtitle">Combined Payment Receipt — {{ $payments->count() }} payment(s) — {{ now()->format('l, M j, Y') }}</div>
                </td>
                <td class="text-right" style="vertical-align: top;">
                    <span class="receipt-badge">Receipt No.: <strong>{{ $payments->first()->receipt_number }}</strong></span>
                </td>
            </tr>
        </table>

        <table class="info-box" cellpadding="0" cellspacing="0">
            <tr><td class="label">Student</td><td>{{ $student->name }}</td></tr>
            <tr><td class="label">Student ID</td><td>{{ $student->student_id_number }}</td></tr>
        </table>

        <div class="section-ribbon">Payments Included</div>
        <table class="data">
            <thead>
                <tr>
                    <th width="25">S/N</th>
                    <th>Receipt No.</th>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Method</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($payments as $payment)
                    <tr @class(['odd' => $loop->iteration % 2 === 0])>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $payment->receipt_number }}</td>
                        <td>{{ $payment->payment_date->format('M j, Y') }}</td>
                        <td>{{ $payment->description() }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                        <td class="text-right">₦{{ number_format($payment->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="grand-total" cellpadding="0" cellspacing="0">
            <tr>
                <td class="gt-label">Grand Total</td>
                <td class="gt-amount text-right">₦{{ number_format($total, 2) }}</td>
            </tr>
        </table>

        @if (($balances ?? collect())->sum('balance') > 0)
            <div class="section-ribbon">Current Balance</div>
            <table class="data">
                <thead>
                    <tr><th>Charge</th><th>Due By</th><th class="text-right">Balance</th></tr>
                </thead>
                <tbody>
                    @foreach ($balances as $balance)
                        <tr @class(['odd' => $loop->iteration % 2 === 0])>
                            <td>{{ $balance['label'] }} Balance</td>
                            <td>{{ $balance['balance'] > 0 && $balance['due_date'] ? $balance['due_date']->format('M j, Y') : '—' }}</td>
                            <td class="text-right">₦{{ number_format($balance['balance'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <table class="grand-total" cellpadding="0" cellspacing="0">
                <tr>
                    <td class="gt-label">Total Outstanding</td>
                    <td class="gt-amount text-right">₦{{ number_format($balances->sum('balance'), 2) }}</td>
                </tr>
            </table>
        @endif

        <p class="warning-box">All payments are final. No refunds after payment.</p>

        <table class="signatures" cellpadding="0" cellspacing="0">
            <tr>
                <td>
                    @if ($signatureDataUri ?? null)
                        <img class="signature-image" src="{{ $signatureDataUri }}"><br>
                    @endif
                    <span class="name">{{ $payments->first()->recordedBy?->name }}</span><br>
                    Secretary Signature
                </td>
                <td>&nbsp;<br>&nbsp;<br>Student's Signature</td>
            </tr>
        </table>
    </div>

    @if ($settings->address || $settings->phone || $settings->website)
        <table class="footer-band" cellpadding="0" cellspacing="0">
            <tr>
                <td>
                    {{ collect([$settings->address, $settings->phone, $settings->website])->filter()->join('  ·  ') }}
                </td>
                @if ($settings->slogan)
                    <td class="footer-tagline">{{ $settings->slogan }}</td>
                @endif
            </tr>
        </table>
    @endif
</body>
</html>
