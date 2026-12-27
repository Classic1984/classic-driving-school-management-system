<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Combined Receipt — {{ $student->name }}</title>
    <style>
        @page { margin: 16px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9px; color: #111827; }
        .logo { height: 36px; margin-bottom: 4px; }
        h1 { font-size: 14px; margin-bottom: 0; }
        h2 { font-size: 8px; font-weight: normal; color: #6b7280; margin-top: 2px; }
        h3 { font-size: 10px; margin-top: 12px; margin-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 4px; }
        th, td { border: 1px solid #d1d5db; padding: 3px 5px; text-align: left; }
        th { background-color: #f3f4f6; text-transform: uppercase; font-size: 7px; }
        tfoot td { font-weight: bold; border-top: 2px solid #9ca3af; }
        .text-right { text-align: right; }
        .student-info { margin-top: 10px; }
        .student-info td { border: none; padding: 1px 8px 1px 0; }
        .student-info th { border: none; background: none; text-transform: none; font-size: 9px; font-weight: bold; color: #111827; width: 95px; }
        .no-refund { margin-top: 14px; text-align: center; font-size: 8px; font-weight: bold; color: #dc2626; }
        .signatures { width: 100%; margin-top: 18px; }
        .signatures td { border: none; border-top: 1px solid #9ca3af; padding-top: 3px; font-size: 8px; color: #6b7280; text-align: center; }
    </style>
</head>
<body>
    @if ($logoDataUri ?? null)
        <img class="logo" src="{{ $logoDataUri }}">
    @endif
    <h1>Classic Driving School &amp; Son Nigeria Limited</h1>
    <h2>Combined Payment Receipt — {{ $payments->count() }} payment(s) — {{ now()->format('l, M j, Y') }}</h2>

    <table class="student-info">
        <tr><th>Student</th><td>{{ $student->name }}</td></tr>
        <tr><th>Student ID</th><td>{{ $student->student_id_number }}</td></tr>
    </table>

    <h3>Payments Included</h3>
    <table>
        <thead>
            <tr>
                <th>Receipt No.</th>
                <th>Date</th>
                <th>Description</th>
                <th>Method</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($payments as $payment)
                <tr>
                    <td>{{ $payment->receipt_number }}</td>
                    <td>{{ $payment->payment_date->format('M j, Y') }}</td>
                    <td>{{ $payment->description() }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                    <td class="text-right">₦{{ number_format($payment->amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4">Grand Total</td>
                <td class="text-right">₦{{ number_format($total, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <table class="signatures">
        <tr>
            <td>{{ $payments->first()->recordedBy?->name }}<br>Secretary Signature</td>
            <td>&nbsp;<br>Student's Signature</td>
        </tr>
    </table>

    <p class="no-refund">All payments are final. No refunds after payment.</p>
</body>
</html>
