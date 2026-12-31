<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class TrainingProgressController extends Controller
{
    /**
     * The full, paginated version of the Dashboard's "Student Training
     * Progress" table, which is itself capped to the 15 most recently
     * enrolled students only.
     *
     * ?status=approaching_completion narrows this to the same list the
     * Dashboard's "Approaching Completion" tile counts - active
     * enrollments within Enrollment::TRAINING_DAYS_REMAINING_THRESHOLD
     * training days of finishing. remainingTrainingDays() depends on live
     * attendance data, not a stored column, so this branch filters in PHP
     * (same as the Dashboard) and paginates the resulting collection by
     * hand instead of at the query level.
     */
    public function index(Request $request): View
    {
        // Totals for the hero row - independent of whichever
        // status tab/programme filter or the approaching_completion branch
        // below is currently applied, so they always reflect the whole
        // training population.
        $totalStudents = Enrollment::distinct('student_id')->count('student_id');
        $statusCounts = [
            'active' => Enrollment::where('status', 'active')->count(),
            'completed' => Enrollment::where('status', 'completed')->count(),
            'locked' => Enrollment::where('status', 'locked')->count(),
        ];
        $trainingToday = Attendance::where('status', 'present')
            ->whereDate('date', today())
            ->distinct('student_id')
            ->count('student_id');

        if ($request->query('status') === 'approaching_completion') {
            $enrollments = Enrollment::where('status', 'active')
                ->with(['student', 'course'])
                ->get()
                ->each(fn (Enrollment $enrollment) => $enrollment->remainingDays = $enrollment->remainingTrainingDays())
                ->filter(fn (Enrollment $enrollment) => $enrollment->remainingDays > 0
                    && $enrollment->remainingDays <= Enrollment::TRAINING_DAYS_REMAINING_THRESHOLD)
                ->sortBy('remainingDays')
                ->values();

            $perPage = 20;
            $page = $request->integer('page', 1);

            $enrollments = new LengthAwarePaginator(
                $enrollments->forPage($page, $perPage)->values(),
                $enrollments->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );

            return view('training-progress.index', compact(
                'enrollments', 'totalStudents', 'statusCounts', 'trainingToday'
            ))->with('statusFilter', 'approaching_completion');
        }

        $status = $request->query('status');
        $selectedStatus = in_array($status, ['active', 'completed', 'locked'], true) ? $status : null;

        $query = Enrollment::with(['student', 'course'])->latest('enrolled_at');

        if ($selectedStatus) {
            $query->where('status', $selectedStatus);
        }

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->integer('course_id'));
        }

        $enrollments = $query->paginate(20)->appends($request->query());
        $courses = Course::orderBy('name')->get(['id', 'name']);

        return view('training-progress.index', compact(
            'enrollments', 'totalStudents', 'statusCounts', 'trainingToday', 'courses'
        ))->with('statusFilter', $selectedStatus);
    }
}
