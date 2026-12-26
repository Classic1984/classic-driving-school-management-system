<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudentRegistrationReportController extends Controller
{
    /**
     * Periods the dashboard's New Students cards link into.
     */
    protected const PERIODS = ['today', 'week', 'month', 'last_6_months', 'year'];

    protected const LABELS = [
        'today' => 'Today',
        'week' => 'This Week',
        'month' => 'This Month',
        'last_6_months' => 'Last 6 Months',
        'year' => 'This Year',
    ];

    /**
     * The click-through list of students who registered during the
     * selected period.
     */
    public function index(Request $request): View
    {
        $period = $this->period($request);
        $month = $this->month($request);

        $students = $this->query($period, $month)->with('courses')->latest('enrollment_date')->get();
        $label = $month ? $month->format('F Y') : self::LABELS[$period];

        return view('student-registration-report.index', compact('students', 'period', 'label'));
    }

    /**
     * Download a CSV (Excel-compatible) export of the same list.
     */
    public function export(Request $request): StreamedResponse
    {
        $period = $this->period($request);
        $month = $this->month($request);
        $students = $this->query($period, $month)->with('courses')->latest('enrollment_date')->get();

        return response()->streamDownload(function () use ($students) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['#', 'Student ID', 'Student Name', 'Email', 'Phone', 'Course(s)', 'Registration Date', 'Status']);

            foreach ($students as $index => $student) {
                fputcsv($handle, $this->row($student, $index + 1));
            }

            fclose($handle);
        }, "student-registration-report-{$period}.csv", ['Content-Type' => 'text/csv']);
    }

    /**
     * Download a printable PDF export of the same list.
     */
    public function exportPdf(Request $request): Response
    {
        $period = $this->period($request);
        $month = $this->month($request);
        $students = $this->query($period, $month)->with('courses')->latest('enrollment_date')->get();
        $label = $month ? $month->format('F Y') : self::LABELS[$period];

        $pdf = Pdf::loadView('student-registration-report.pdf', compact('students', 'label'));

        return $pdf->download("student-registration-report-{$period}.pdf");
    }

    protected function period(Request $request): string
    {
        $period = $request->query('period', 'today');

        return in_array($period, self::PERIODS, true) ? $period : 'today';
    }

    /**
     * An explicit "YYYY-MM" calendar month from the Registration Trend
     * chart's per-point links, overriding $period below so a past month
     * (not just "this month") can be drilled into.
     */
    protected function month(Request $request): ?Carbon
    {
        $month = $request->query('month');

        if ($month && \DateTime::createFromFormat('Y-m', $month) !== false) {
            return Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        }

        return null;
    }

    /**
     * A walk-in who only ever came in for a Learner's Permit, Driver's
     * License, or a certificate never enrolled in a course - they belong
     * on the Service Applicants side, not counted or listed here as a
     * "new student" (see the dashboard's students_in_program figure).
     */
    protected function query(string $period, ?Carbon $month = null): Builder
    {
        if ($month) {
            return Student::whereHas('courses')
                ->whereDate('enrollment_date', '>=', $month->toDateString())
                ->whereDate('enrollment_date', '<=', $month->copy()->endOfMonth()->toDateString());
        }

        [$from, $to] = match ($period) {
            'week' => [now()->startOfWeek(), now()->endOfWeek()],
            'month' => [now()->startOfMonth(), now()->endOfMonth()],
            // Same 6-calendar-month window (current month plus the 5
            // before it) as the dashboard's Registration Trend chart, so
            // its "Avg / Month" tile links to exactly what it's averaging.
            'last_6_months' => [now()->subMonthsNoOverflow(5)->startOfMonth(), now()->endOfMonth()],
            'year' => [now()->startOfYear(), now()->endOfYear()],
            default => [today(), today()],
        };

        return Student::whereHas('courses')
            ->whereDate('enrollment_date', '>=', $from->toDateString())
            ->whereDate('enrollment_date', '<=', $to->toDateString());
    }

    /**
     * @return array<int, string>
     */
    protected function row(Student $student, int $number): array
    {
        return [
            $number,
            $student->student_id_number,
            $student->name,
            $student->email,
            $student->phone,
            $student->courses->pluck('name')->implode(', '),
            $student->enrollment_date->format('Y-m-d'),
            ucfirst($student->status),
        ];
    }
}
