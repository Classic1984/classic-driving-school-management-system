<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInstructorRequest;
use App\Http\Requests\UpdateInstructorRequest;
use App\Models\ActivityLog;
use App\Models\Instructor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class InstructorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));

        $instructors = Instructor::with('user')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalInstructors = Instructor::count();
        $activeInstructors = Instructor::where('status', 'active')->count();
        $inactiveInstructors = Instructor::where('status', 'inactive')->count();
        $appAccessInstructors = Instructor::whereNotNull('user_id')->count();

        return view('instructors.index', compact('instructors', 'search', 'totalInstructors', 'activeInstructors', 'inactiveInstructors', 'appAccessInstructors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('instructors.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreInstructorRequest $request): RedirectResponse
    {
        $instructor = Instructor::create($request->validated());

        ActivityLog::record("Added instructor {$instructor->name}");

        return Redirect::route('instructors.index')->with('status', 'instructor-created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Instructor $instructor): View
    {
        $instructor->load('courses');

        return view('instructors.show', compact('instructor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Instructor $instructor): View
    {
        return view('instructors.edit', compact('instructor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateInstructorRequest $request, Instructor $instructor): RedirectResponse
    {
        $instructor->update($request->validated());

        ActivityLog::record("Updated instructor {$instructor->name}");

        return Redirect::route('instructors.index')->with('status', 'instructor-updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Instructor $instructor): RedirectResponse
    {
        $name = $instructor->name;

        // If this instructor still has app access, their login account is
        // deleted along with them - otherwise it's left pointing at a
        // deleted instructor, and every instructor-app request the account
        // makes (dashboard, attendance, assessments) crashes rather than
        // failing gracefully.
        if ($instructor->hasAppAccess()) {
            $instructor->user->delete();
        }

        $instructor->delete();

        ActivityLog::record("Removed instructor {$name}");

        return Redirect::route('instructors.index')->with('status', 'instructor-deleted');
    }
}
