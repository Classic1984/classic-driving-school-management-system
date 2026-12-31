<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Students</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #111827; }
        h1 { font-size: 18px; margin-bottom: 0; }
        h2 { font-size: 11px; font-weight: normal; color: #6b7280; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: left; }
        th { background-color: #f3f4f6; text-transform: uppercase; font-size: 10px; }
        td.capitalize { text-transform: capitalize; }
    </style>
</head>
<body>
    <h1>Classic Driving School &amp; Son Nigeria Limited</h1>
    <h2>Students — Generated {{ now()->format('l, M j, Y g:i A') }}</h2>

    <table>
        <thead>
            <tr>
                <th>Student ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Course</th>
                <th>Status</th>
                <th>Payment</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                @php
                    $locked = $student->courses->contains(fn ($course) => $course->pivot->status === 'locked');
                @endphp
                <tr>
                    <td>{{ $student->student_id_number }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td class="capitalize">{{ $student->course_type }}</td>
                    <td class="capitalize">{{ $student->status }}</td>
                    <td>{{ $locked ? 'Locked' : 'Clear' }}</td>
                </tr>
            @empty
                <tr><td colspan="7">No students found.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
