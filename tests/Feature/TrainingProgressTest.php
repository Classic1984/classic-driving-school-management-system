<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrainingProgressTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/training-progress')->assertRedirect('/login');
    }

    public function test_it_shows_every_enrollments_progress_not_just_the_dashboards_capped_fifteen(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['name' => 'Beginner Program', 'duration_weeks' => 2]);

        // More than the Dashboard's 15-row cap.
        $students = Student::factory()->count(18)->create();
        foreach ($students as $student) {
            $student->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active']);
        }

        $response = $this->actingAs($user)->get('/training-progress');

        $response->assertOk();
        $response->assertSee('Beginner Program');
        $response->assertSee('Progress');
        $response->assertSee('Duration');
    }

    public function test_the_dashboard_links_to_the_full_training_progress_list(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create();
        $student->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee(route('training-progress.index'), false);
    }

    public function test_it_shows_the_locked_reason_for_locked_enrollments(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['fee' => 100]);
        $student->courses()->attach($course->id, [
            'enrolled_at' => now()->subDays(10),
            'due_date' => now()->subDays(6),
            'status' => 'locked',
            'locked_reason' => 'overdue_balance',
        ]);

        $response = $this->actingAs($user)->get('/training-progress');

        $response->assertOk();
        $response->assertSee('Overdue Balance');
    }

    public function test_the_approaching_completion_filter_only_shows_active_enrollments_near_the_training_day_limit(): void
    {
        $user = User::factory()->create();

        $nearlyDone = Student::factory()->create(['name' => 'Nearly Done']);
        $course = Course::factory()->create(['duration_weeks' => 1]);
        $nearlyDone->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active', 'fee' => 1000]);
        for ($day = 1; $day <= 3; $day++) {
            \App\Models\Attendance::factory()->create([
                'student_id' => $nearlyDone->id,
                'course_id' => $course->id,
                'date' => now()->subDays($day)->toDateString(),
                'status' => 'present',
                'duration' => 1,
            ]);
        }

        // Plenty of training days left - must not appear in the filtered list.
        $justStarted = Student::factory()->create(['name' => 'Just Started']);
        $justStarted->courses()->attach(Course::factory()->create(['duration_weeks' => 4])->id, [
            'enrolled_at' => now(), 'status' => 'active', 'fee' => 1000,
        ]);

        // Completed - no longer "active", must not appear either.
        $completed = Student::factory()->create(['name' => 'Already Completed']);
        $completed->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'completed', 'fee' => 1000]);

        $response = $this->actingAs($user)->get(route('training-progress.index', ['status' => 'approaching_completion']));

        $response->assertOk();
        $response->assertSee('Nearly Done');
        $response->assertDontSee('Just Started');
        $response->assertDontSee('Already Completed');
        $response->assertSee('View All Enrollments');
    }

    public function test_it_shows_the_total_students_and_status_tab_counts(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create();

        $active = Student::factory()->count(2)->create();
        foreach ($active as $student) {
            $student->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active']);
        }

        $completed = Student::factory()->create();
        $completed->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'completed']);

        $locked = Student::factory()->create();
        $locked->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'locked', 'locked_reason' => 'overdue_balance']);

        $response = $this->actingAs($user)->get('/training-progress');

        $response->assertOk();
        $response->assertSee('Total Students');
        $response->assertSee('Active in Training');
        $response->assertSee('Training Today');
        $response->assertSee('Training Expired');
        $response->assertSee('All Students (4)', false);
        $response->assertSee('Active (2)', false);
        $response->assertSee('Completed (1)', false);
        $response->assertSee('Expired (1)', false);
    }

    public function test_it_filters_the_list_by_status_tab(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create();

        $active = Student::factory()->create(['name' => 'Active Student']);
        $active->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active']);

        $completed = Student::factory()->create(['name' => 'Completed Student']);
        $completed->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'completed']);

        $response = $this->actingAs($user)->get(route('training-progress.index', ['status' => 'completed']));

        $response->assertOk();
        $response->assertSee('Completed Student');
        $response->assertDontSee('Active Student');
    }

    public function test_it_filters_the_list_by_programme(): void
    {
        $user = User::factory()->create();
        $courseA = Course::factory()->create(['name' => 'Programme A']);
        $courseB = Course::factory()->create(['name' => 'Programme B']);

        $studentA = Student::factory()->create(['name' => 'Student A']);
        $studentA->courses()->attach($courseA->id, ['enrolled_at' => now(), 'status' => 'active']);

        $studentB = Student::factory()->create(['name' => 'Student B']);
        $studentB->courses()->attach($courseB->id, ['enrolled_at' => now(), 'status' => 'active']);

        $response = $this->actingAs($user)->get(route('training-progress.index', ['course_id' => $courseA->id]));

        $response->assertOk();
        $response->assertSee('Student A');
        $response->assertDontSee('Student B');
    }
}
