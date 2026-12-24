<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $student->name }} - Training Scan Code</title>
    <style>
        @page { margin: 0; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #1f2937; margin: 0; }
        .card { border: 1.5px solid #1e3a5f; border-radius: 8px; padding: 10px 14px; margin: 6px; text-align: center; }
        .brand { font-size: 9px; font-weight: bold; color: #1e3a5f; margin: 0; }
        .brand-sub { font-size: 6px; letter-spacing: 1.5px; color: #d97706; margin: 2px 0 0; text-transform: uppercase; }
        .student-name { font-size: 11px; font-weight: bold; color: #111827; margin: 8px 0 0; }
        .student-id { font-size: 8px; color: #6b7280; margin: 1px 0 0; }
        .instructions { font-size: 6.5px; color: #374151; margin: 7px 6px 0; }
        .note { font-size: 5.5px; color: #9ca3af; margin: 3px 6px 0; }
    </style>
</head>
<body>
    <div class="card">
        <p class="brand">CLASSIC DRIVING SCHOOL &amp; SON NIGERIA LIMITED</p>
        <p class="brand-sub">Training Scan Code</p>

        <p class="student-name">{{ $student->name }}</p>
        <p class="student-id">{{ $student->student_id_number }}</p>

        <p style="margin-top: 7px;">
            <img src="{{ app(\App\Services\QrCodeGenerator::class)->dataUri($student->trainingCheckInUrl(), 100) }}" width="100" height="100">
        </p>

        <p class="instructions">Scan this code at the front desk every training day to log your attendance automatically.</p>
        <p class="note">Keep this card - it is unique to you and works for every training day until your course ends.</p>
    </div>
</body>
</html>
