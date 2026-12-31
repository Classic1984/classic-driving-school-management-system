<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Instructor;
use App\Models\TheoryClass;
use App\Models\TheoryClassCancellation;
use App\Services\WebPushService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TheoryClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $theoryClasses = TheoryClass::with(['instructor', 'attendances'])
            ->orderByDesc('class_date')
            ->paginate(15);

        // The weekly reminder job normally creates today's class
        // automatically at 8am - this only matters as a fallback for
        // when that scheduled run doesn't happen, so staff aren't stuck
        // waiting on it.
        $todaysClassExists = TheoryClass::whereDate('class_date', today())->exists();
        $todaysClassCancelled = TheoryClassCancellation::whereDate('class_date', today())->exists();

        $allClasses = TheoryClass::with('attendances')->get();
        $totalClasses = $allClasses->count();
        $classesThisMonth = $allClasses->filter(fn (TheoryClass $class) => $class->class_date->isSameMonth(now()))->count();
        $averageAttendance = $totalClasses > 0
            ? (int) round($allClasses->avg(fn (TheoryClass $class) => $class->attendancePercentage()))
            : 0;

        return view('theory-classes.index', compact(
            'theoryClasses',
            'todaysClassExists',
            'todaysClassCancelled',
            'totalClasses',
            'classesThisMonth',
            'averageAttendance',
        ));
    }

    /**
     * Manual fallback for creating today's class roster, for when the
     * scheduled app:send-theory-class-reminder run (which normally does
     * this automatically at 8am) doesn't fire - the same failure mode
     * the scheduler heartbeat on the Activity Log page exists to catch.
     */
    public function createToday(): RedirectResponse
    {
        if (TheoryClassCancellation::whereDate('class_date', today())->exists()) {
            return Redirect::route('theory-classes.index')->with('status', 'theory-class-cancelled-today');
        }

        $theoryClass = TheoryClass::firstOrCreate(['class_date' => today()]);

        ActivityLog::record("Manually created today's theory class ({$theoryClass->class_date->toFormattedDateString()})");

        return Redirect::route('theory-classes.show', $theoryClass)->with('status', 'theory-class-created');
    }

    /**
     * Display the specified resource.
     */
    public function show(TheoryClass $theoryClass): View
    {
        $theoryClass->load(['instructor', 'attendances.student']);

        $expectedStudents = $theoryClass->expectedStudents();
        $attendanceByStudentId = $theoryClass->attendances->keyBy('student_id');

        $roster = $expectedStudents->map(fn ($student) => [
            'student' => $student,
            'attendance' => $attendanceByStudentId->get($student->id),
        ])->sortBy('student.name')->values();

        $instructors = Instructor::orderBy('name')->get();

        return view('theory-classes.show', compact('theoryClass', 'roster', 'instructors'));
    }

    /**
     * Update the class-level details (topic, instructor, notes), and
     * optionally upload or replace the lecture material for this class -
     * a phone's camera roll, "Files" app, or a document saved from
     * WhatsApp/email all work here through the browser's own file picker,
     * so there's nothing extra to install.
     */
    public function update(Request $request, TheoryClass $theoryClass): RedirectResponse
    {
        $data = $request->validate([
            'topic' => ['nullable', 'string', 'max:255'],
            'instructor_id' => ['nullable', 'integer', 'exists:instructors,id'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'notes' => ['nullable', 'string'],
            'materials' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,csv,ppt,pptx,jpg,jpeg,png', 'max:20480'],
        ]);
        unset($data['materials']);

        if ($request->hasFile('materials')) {
            if ($theoryClass->materials_path) {
                Storage::disk('public')->delete($theoryClass->materials_path);
            }

            $file = $request->file('materials');
            $data['materials_path'] = $file->store('theory-class-materials', 'public');
            $data['materials_original_name'] = $file->getClientOriginalName();
        }

        $previousInstructorId = $theoryClass->instructor_id;

        $theoryClass->update($data);

        ActivityLog::record("Updated theory class details for {$theoryClass->class_date->toFormattedDateString()}");

        if ($theoryClass->instructor_id && $theoryClass->instructor_id !== $previousInstructorId) {
            $this->notifyInstructorOfAssignment($theoryClass);
        }

        return Redirect::route('theory-classes.show', $theoryClass)->with('status', 'theory-class-updated');
    }

    /**
     * Delete a theory class session, along with its attendance records
     * (cascade-deleted at the DB level) - for removing a duplicate or
     * mistakenly-created session. Admin-only, matching the destroy gate
     * already used for courses/instructors/vehicles/attendances.
     */
    public function destroy(TheoryClass $theoryClass): RedirectResponse
    {
        $date = $theoryClass->class_date->toFormattedDateString();
        $theoryClass->delete();

        ActivityLog::record("Deleted the theory class on {$date}");

        return Redirect::route('theory-classes.index')->with('status', 'theory-class-deleted');
    }

    /**
     * Push the newly-assigned instructor that they've got a theory class
     * to teach, if they've got the app installed and notifications
     * enabled - a no-op otherwise (WebPushService itself checks app
     * access and VAPID configuration).
     */
    protected function notifyInstructorOfAssignment(TheoryClass $theoryClass): void
    {
        $instructor = $theoryClass->instructor ?? Instructor::find($theoryClass->instructor_id);

        if (! $instructor?->hasAppAccess()) {
            return;
        }

        app(WebPushService::class)->sendToUser(
            $instructor->user,
            'Theory Class Assigned',
            "You've been assigned to teach the theory class on {$theoryClass->class_date->toFormattedDateString()}.",
            route('instructor.dashboard')
        );
    }
}
