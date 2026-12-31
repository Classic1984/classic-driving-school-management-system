<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bank Reconciliation - {{ $bankReconciliation->period_start->format('M j') }} to {{ $bankReconciliation->period_end->format('M j, Y') }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #111827; }
        h1 { font-size: 18px; margin-bottom: 0; }
        h2 { font-size: 11px; font-weight: normal; color: #6b7280; margin-top: 4px; }
        h3 { font-size: 14px; margin-top: 24px; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: left; }
        th { background-color: #f3f4f6; text-transform: uppercase; font-size: 10px; }
        .text-right { text-align: right; }
        .summary { margin-top: 10px; font-size: 11px; }
        .summary span { margin-right: 18px; }
        .status { margin-top: 4px; font-size: 11px; font-weight: bold; }
        .status.completed { color: #15803d; }
        .status.in_progress { color: #b45309; }
    </style>
</head>
<body>
    <h1>Classic Driving School &amp; Son Nigeria Limited</h1>
    <h2>Bank Reconciliation — {{ $bankReconciliation->period_start->format('M j') }} – {{ $bankReconciliation->period_end->format('M j, Y') }} — Generated {{ now()->format('l, M j, Y g:i A') }}</h2>

    <p class="status {{ $bankReconciliation->status }}">{{ str_replace('_', ' ', ucfirst($bankReconciliation->status)) }}</p>
    @if ($bankReconciliation->opening_balance !== null || $bankReconciliation->closing_balance !== null)
        <p>
            @if ($bankReconciliation->opening_balance !== null) Opening Balance: ₦{{ number_format($bankReconciliation->opening_balance, 2) }} @endif
            @if ($bankReconciliation->closing_balance !== null) &nbsp;&nbsp;|&nbsp;&nbsp; Closing Balance: ₦{{ number_format($bankReconciliation->closing_balance, 2) }} @endif
        </p>
    @endif

    <p class="summary">
        <span>{{ $bankReconciliation->lines->count() }} Bank Lines</span>
        <span>{{ $bankReconciliation->lines->where('status', 'matched')->count() }} Matched</span>
        <span>{{ $bankReconciliation->lines->where('status', 'unmatched')->count() }} Unmatched</span>
        <span>{{ $bankReconciliation->lines->where('status', 'ignored')->count() }} Ignored</span>
    </p>

    <h3>Bank Statement Lines</h3>
    <table>
        <thead>
            <tr><th>Date</th><th>Description</th><th class="text-right">Amount</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse ($bankReconciliation->lines->sortBy('line_date') as $line)
                <tr>
                    <td>{{ $line->line_date->format('M j, Y') }}</td>
                    <td>{{ $line->description }}</td>
                    <td class="text-right">₦{{ number_format($line->amount, 2) }}</td>
                    <td>{{ ucfirst($line->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="4">No bank statement lines recorded.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>Recorded in the Books, Not Yet Matched to a Bank Line</h3>
    <table>
        <thead>
            <tr><th>Date</th><th>Description</th><th class="text-right">Amount</th></tr>
        </thead>
        <tbody>
            @forelse ($unmatchedMovements as $movement)
                <tr>
                    <td>{{ $movement['date']->format('M j, Y') }}</td>
                    <td>{{ $movement['description'] }}</td>
                    <td class="text-right">₦{{ number_format($movement['amount'], 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="3">Everything recorded in the books for this period is matched.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
