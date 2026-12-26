<?php

namespace Tests\Feature;

use App\Models\AssessmentRequest;
use App\Models\Attendance;
use App\Models\Certificate;
use App\Models\CorporateCompany;
use App\Models\CorporateInvoice;
use App\Models\Course;
use App\Models\DiscountRequest;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\PaymentAllocation;
use App\Models\Service;
use App\Models\Student;
use App\Models\StudentCorrectionRequest;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_training_statistics_linking_to_the_training_report(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create();

        $today1 = Student::factory()->create();
        $today2 = Student::factory()->create();
        Attendance::factory()->create(['student_id' => $today1->id, 'course_id' => $course->id, 'date' => now(), 'status' => 'present']);
        Attendance::factory()->create(['student_id' => $today2->id, 'course_id' => $course->id, 'date' => now(), 'status' => 'present']);
        // Not counted: absent status, and a login outside today.
        $absent = Student::factory()->create();
        Attendance::factory()->create(['student_id' => $absent->id, 'course_id' => $course->id, 'date' => now(), 'status' => 'absent']);
        $old = Student::factory()->create();
        Attendance::factory()->create(['student_id' => $old->id, 'course_id' => $course->id, 'date' => now()->subYear(), 'status' => 'present']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Training Statistics');
        // "Today" is intentionally skipped in this panel - it duplicates
        // the At a Glance Training & Operations tile's "Students Trained
        // Today" row.
        $response->assertSee(route('training-report.index', ['period' => 'week']), false);
        $response->assertSee(route('training-report.index', ['period' => 'month']), false);
        $response->assertSee(route('training-report.index', ['period' => 'year']), false);
    }

    public function test_at_a_glance_shows_absences_linking_to_the_absence_report(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create();

        $absent1 = Student::factory()->create();
        $absent2 = Student::factory()->create();
        Attendance::factory()->create(['student_id' => $absent1->id, 'course_id' => $course->id, 'date' => now(), 'status' => 'absent']);
        Attendance::factory()->create(['student_id' => $absent2->id, 'course_id' => $course->id, 'date' => now(), 'status' => 'absent']);
        // Not counted: present status, and an absence outside today.
        $present = Student::factory()->create();
        Attendance::factory()->create(['student_id' => $present->id, 'course_id' => $course->id, 'date' => now(), 'status' => 'present']);
        $old = Student::factory()->create();
        Attendance::factory()->create(['student_id' => $old->id, 'course_id' => $course->id, 'date' => now()->subYear(), 'status' => 'absent']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        // The standalone Absences panel is gone - its week/month/year
        // figures now live as rows in the At a Glance Training &
        // Operations tile, and "today" comes from the live Today's
        // Attendance roster (a separate modal) rather than a finalized
        // Attendance count, which would misleadingly read as 0 all day
        // (see FinalizeDailyAttendance).
        $response->assertSee('Absent This Week');
        $response->assertSee(route('absence-report.index', ['period' => 'week']), false);
        $response->assertSee(route('absence-report.index', ['period' => 'month']), false);
        $response->assertSee(route('absence-report.index', ['period' => 'year']), false);
        $response->assertDontSee(route('absence-report.index', ['period' => 'today']), false);
    }

    public function test_dashboard_shows_live_counts_and_totals(): void
    {
        $user = User::factory()->create();

        Student::factory()->count(3)->create();
        Instructor::factory()->count(2)->create();
        Certificate::factory()->count(4)->create();

        Payment::factory()->create(['amount' => 500, 'status' => 'paid', 'payment_date' => now()]);
        Payment::factory()->create(['amount' => 300, 'status' => 'paid', 'payment_date' => now()]);
        // Not counted towards today's payments total.
        Payment::factory()->create(['amount' => 999, 'status' => 'pending', 'payment_date' => now()]);
        Payment::factory()->create(['amount' => 700, 'status' => 'paid', 'payment_date' => now()->subDays(2)]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('3');
        $response->assertSee('800.00');
        $response->assertSee('2');
        $response->assertSee('4');
    }

    public function test_paid_today_includes_a_corporate_invoice_payment_recorded_today(): void
    {
        $user = User::factory()->create();

        Payment::factory()->create(['amount' => 500, 'status' => 'paid', 'payment_date' => now()]);
        $company = CorporateCompany::factory()->create();
        $invoice = CorporateInvoice::factory()->create(['corporate_company_id' => $company->id]);
        $invoice->payments()->create([
            'amount' => 300,
            'payment_method' => 'bank_transfer',
            'payment_date' => now(),
            'recorded_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertViewHas('stats', fn (array $stats) => (float) $stats['payments'] === 800.0);
    }

    public function test_the_revenue_today_modal_shows_a_corporate_invoice_payment(): void
    {
        $user = User::factory()->create();
        $company = CorporateCompany::factory()->create(['name' => 'Arco Worldwide']);
        $invoice = CorporateInvoice::factory()->create(['corporate_company_id' => $company->id]);
        $invoice->payments()->create([
            'amount' => 300,
            'payment_method' => 'bank_transfer',
            'payment_date' => now(),
            'recorded_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeInOrder(['Arco Worldwide', "Invoice {$invoice->invoice_number}"]);
    }

    public function test_a_secretary_sees_the_corporate_payer_name_without_a_link_they_cannot_follow(): void
    {
        $secretary = User::factory()->secretary()->create();
        $company = CorporateCompany::factory()->create(['name' => 'Arco Worldwide']);
        $invoice = CorporateInvoice::factory()->create(['corporate_company_id' => $company->id]);
        $invoice->payments()->create([
            'amount' => 300,
            'payment_method' => 'bank_transfer',
            'payment_date' => now(),
            'recorded_by' => $secretary->id,
        ]);

        $response = $this->actingAs($secretary)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Arco Worldwide');
        $response->assertDontSee(route('corporate-invoices.show', $invoice), false);
    }

    public function test_dashboard_shows_a_new_leads_count_linking_to_the_filtered_lead_list(): void
    {
        $user = User::factory()->create();

        Lead::factory()->count(2)->create(['status' => 'new']);
        Lead::factory()->create(['status' => 'contacted']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('New Leads');
        $response->assertSee(route('leads.index', ['status' => 'new']), false);
    }

    public function test_dashboard_shows_new_students_today_this_week_this_month_and_this_year(): void
    {
        $user = User::factory()->create();

        // Registered today: counted in today, this week, this month, and this year.
        Student::factory()->create(['enrollment_date' => now()]);
        // Earlier this month but outside the current week.
        Student::factory()->create(['enrollment_date' => now()->startOfMonth()]);
        // A previous year, not counted in today/week/month/year.
        Student::factory()->create(['enrollment_date' => now()->subYear()]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('New Students');
        $response->assertSee('Today');
        $response->assertSee('This Year');
    }

    public function test_the_new_students_cards_link_to_the_student_registration_report(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee(route('student-registration-report.index', ['period' => 'today']), false);
        $response->assertSee(route('student-registration-report.index', ['period' => 'year']), false);
    }

    public function test_director_sees_this_week_this_month_and_all_time_payment_totals(): void
    {
        $director = User::factory()->director()->create();

        // In the current week and month.
        Payment::factory()->create(['amount' => 500, 'status' => 'paid', 'payment_date' => now()]);
        // Earlier this month but outside the current week.
        Payment::factory()->create(['amount' => 300, 'status' => 'paid', 'payment_date' => now()->startOfMonth()]);
        // A previous month, still counted in the all-time total.
        Payment::factory()->create(['amount' => 200, 'status' => 'paid', 'payment_date' => now()->subYear()]);

        $response = $this->actingAs($director)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('This Week');
        $response->assertSee('This Month');
        $response->assertSee('All Time');
        $response->assertSee('1,000.00');
    }

    public function test_this_weeks_payment_total_includes_a_payment_dated_the_first_day_of_the_week(): void
    {
        // Regression test: whereBetween() against a date column with an
        // uncast Carbon lower bound stringifies as "Y-m-d 00:00:00", which
        // sorts *after* a plain "Y-m-d" stored value - silently excluding
        // a payment dated exactly on the Monday the week starts.
        $director = User::factory()->director()->create();
        Payment::factory()->create(['amount' => 500, 'status' => 'paid', 'payment_date' => now()->startOfWeek()->toDateString()]);

        $response = $this->actingAs($director)->get('/dashboard');

        $response->assertOk();
        $response->assertViewHas('paymentTotals', fn (array $totals) => (float) $totals['week'] === 500.0);
    }

    public function test_this_weeks_new_students_count_includes_a_student_enrolled_the_first_day_of_the_week(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['enrollment_date' => now()->startOfWeek()->toDateString()]);
        $student->courses()->attach(Course::factory()->create()->id, ['enrolled_at' => now(), 'status' => 'active']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertViewHas('newStudentTotals', fn (array $totals) => $totals['week'] === 1);
    }

    /**
     * Regression test: a walk-in who only ever paid for a Learner's
     * Permit/Driver's License/certificate never enrolls in a course, and
     * must never be counted as a "new student" here - see
     * $stats['students_in_program'] for the same distinction.
     */
    public function test_new_students_count_excludes_a_walk_in_only_student(): void
    {
        $user = User::factory()->create();
        Student::factory()->create(['enrollment_date' => now()->toDateString()]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertViewHas('newStudentTotals', fn (array $totals) => $totals['today'] === 0);
    }

    public function test_the_registration_trend_excludes_a_walk_in_only_student(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['enrollment_date' => now()->startOfMonth()->toDateString()]);
        $student->courses()->attach(Course::factory()->create()->id, ['enrolled_at' => now(), 'status' => 'active']);
        Student::factory()->create(['enrollment_date' => now()->startOfMonth()->toDateString()]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertViewHas('registrationTrend', fn (array $trend) => end($trend)['value'] === 1.0);
    }

    public function test_payment_totals_include_corporate_invoice_payments(): void
    {
        $director = User::factory()->director()->create();

        Payment::factory()->create(['amount' => 500, 'status' => 'paid', 'payment_date' => now()]);
        $company = CorporateCompany::factory()->create();
        $invoice = CorporateInvoice::factory()->create(['corporate_company_id' => $company->id]);
        $invoice->payments()->create([
            'amount' => 300,
            'payment_method' => 'bank_transfer',
            'payment_date' => now(),
            'recorded_by' => $director->id,
        ]);

        $response = $this->actingAs($director)->get('/dashboard');

        $response->assertOk();
        $response->assertViewHas('paymentTotals', fn (array $totals) => (float) $totals['week'] === 800.0
            && (float) $totals['month'] === 800.0
            && (float) $totals['all_time'] === 800.0);
    }

    public function test_the_total_payments_cards_link_to_the_payments_index_by_period(): void
    {
        $director = User::factory()->director()->create();

        $response = $this->actingAs($director)->get('/dashboard');

        $response->assertOk();
        $response->assertSee(route('payments.index', ['period' => 'week']), false);
        $response->assertSee(route('payments.index', ['period' => 'month']), false);
        $response->assertSee(route('payments.index', ['period' => 'all_time']), false);
    }

    public function test_non_director_does_not_see_the_payment_totals_breakdown(): void
    {
        $user = User::factory()->admin()->create();

        Payment::factory()->create(['amount' => 500, 'status' => 'paid', 'payment_date' => now()]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertDontSee('Total Payments');
        $response->assertDontSee('All Time');
    }

    public function test_a_secretary_sees_todays_revenue_but_no_other_money_figures(): void
    {
        $secretary = User::factory()->secretary()->create();
        Payment::factory()->create(['amount' => 500, 'status' => 'paid', 'payment_date' => now()]);

        $response = $this->actingAs($secretary)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Paid Today');
        $response->assertSee('Revenue Today');
        $response->assertSee('500.00', false);
        $response->assertSee('Pending Payments');
        $response->assertDontSee('Revenue Leakage');
        $response->assertDontSee('Total Payments');
        $response->assertDontSee('All Time');
    }

    public function test_a_secretary_sees_the_pending_payments_total_but_not_the_per_student_breakdown(): void
    {
        $secretary = User::factory()->secretary()->create();
        $student = Student::factory()->create(['name' => 'Owes Money']);
        $course = Course::factory()->create(['fee' => 4200]);
        // due_date is set well outside the payment-risk warning window, so
        // this enrollment doesn't also surface via the (secretary-visible)
        // At-Risk Students widget - this test is isolated to Pending Payments.
        $student->courses()->attach($course->id, ['enrolled_at' => now(), 'due_date' => now()->addMonths(2), 'status' => 'active', 'fee' => 4200]);

        $response = $this->actingAs($secretary)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('4,200.00');
        // The aggregate is visible, but the drill-down (which students, how
        // much each) stays Director-only - the modal isn't even rendered.
        // (The student's own name legitimately appears elsewhere on the page,
        // e.g. the Active Students list, so this isn't checked here.)
        $response->assertDontSee('pending_payments-modal', false);
    }

    public function test_a_director_sees_the_pending_payments_drill_down(): void
    {
        $director = User::factory()->director()->create();
        $student = Student::factory()->create(['name' => 'Owes Money']);
        $course = Course::factory()->create(['fee' => 4200]);
        $student->courses()->attach($course->id, ['enrolled_at' => now(), 'due_date' => now()->addMonths(2), 'status' => 'active', 'fee' => 4200]);

        $response = $this->actingAs($director)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('4,200.00');
        $response->assertSee('pending_payments-modal', false);
    }

    public function test_the_dashboard_does_not_lazy_load_student_or_course_per_active_enrollment(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['fee' => 4200]);

        foreach (range(1, 3) as $i) {
            $student = Student::factory()->create();
            $student->courses()->attach($course->id, ['enrolled_at' => now(), 'due_date' => now()->addMonths(2), 'status' => 'active', 'fee' => 4200]);
        }

        DB::enableQueryLog();
        $this->actingAs($user)->get('/dashboard')->assertOk();
        $queryLog = DB::getQueryLog();
        DB::disableQueryLog();

        // DashboardController::index()'s active-enrollment refresh reads
        // $this->student and $this->course on every enrollment inside
        // refreshStatus(). Without eager-loading those relations first,
        // each access issues its own single-row "where id = ?" lookup - one
        // per enrollment - rather than the one batched "where id in (...)"
        // query eager-loading produces regardless of how many there are.
        $individualLookups = collect($queryLog)->filter(
            fn (array $query) => preg_match('/"students"\."id" = \?|"courses"\."id" = \?/', $query['query'])
        );

        $this->assertCount(0, $individualLookups);
    }

    public function test_the_walk_in_students_hero_tile_counts_only_students_with_no_course_enrollment(): void
    {
        $user = User::factory()->create();
        $enrolledStudent = Student::factory()->create();
        $course = Course::factory()->create();
        $enrolledStudent->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active']);
        Student::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Walk-in Students');
        // Total Students counts only the one actually enrolled in a course -
        // the walk-in-only registrant is represented by its own tile, not
        // folded into this total.
        $response->assertSeeInOrder(['Total Students', '1', 'Walk-in Students', '1']);
    }

    /**
     * Regression test: the Total Students hero tile used to add the
     * walk-in-only count into its own figure (and its "In Program · N
     * Walk-in" sub-caption), even though clicking it goes to the Students
     * index - which, since walk-ins were split into their own section, no
     * longer lists them. The tile's number must match what that page
     * actually shows.
     */
    public function test_total_students_hero_tile_excludes_walkin_only_registrants(): void
    {
        $user = User::factory()->create();
        $trainee = Student::factory()->create();
        $course = Course::factory()->create();
        $trainee->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active']);
        Student::factory()->count(3)->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeInOrder(['Total Students', '1']);
        $response->assertDontSee('3 '.__('Walk-in'));
    }

    public function test_a_director_sees_a_shortcut_to_record_an_investment_return(): void
    {
        $director = User::factory()->director()->create();

        $response = $this->actingAs($director)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Investment Return');
        $response->assertSee(route('expenses.create', ['category' => 'investment_return']), false);
    }

    public function test_a_secretary_does_not_see_a_shortcut_to_record_an_investment_return(): void
    {
        $secretary = User::factory()->secretary()->create();

        $response = $this->actingAs($secretary)->get('/dashboard');

        $response->assertOk();
        $response->assertDontSee('Investment Return');
    }

    public function test_a_director_still_sees_revenue_figures_on_the_dashboard(): void
    {
        $director = User::factory()->director()->create();
        Payment::factory()->create(['amount' => 500, 'status' => 'paid', 'payment_date' => now()]);

        $response = $this->actingAs($director)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Paid Today');
        $response->assertSee('Revenue Today');
        $response->assertSee('500.00');
    }

    public function test_a_secretary_sees_a_locked_students_balance_and_the_locked_count(): void
    {
        $secretary = User::factory()->secretary()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['name' => 'Locked Course', 'fee' => 6543]);
        $student->courses()->attach($course->id, [
            'enrolled_at' => now()->subDays(10),
            'due_date' => now()->subDays(6),
            'status' => 'locked',
            'locked_reason' => 'overdue_balance',
        ]);

        $response = $this->actingAs($secretary)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Locked');
        // A secretary sees the same locked-enrollment balance a director
        // does, same as the Locked Balance hero tile itself - but this
        // still isn't counted into the Pending Payments total, since a
        // locked balance is already represented by the Locked Balance
        // tile, not Pending Payments.
        $response->assertSee('Locked Course · ₦6,543.00');
    }

    /**
     * Regression test: an enrollment can go overdue without its persisted
     * status column ever being flipped to "locked" - that only happens the
     * next time something calls refreshStatus()/reconcile() on it (a
     * payment, the daily app:refresh-enrollment-locks job, or someone
     * trying to log attendance). Before this was fixed, such a student was
     * invisible on this tile - staff only discovered they were locked when
     * attendance logging rejected them. Loading the dashboard must catch
     * this live, not just trust the stale column.
     */
    public function test_the_locked_tile_catches_an_overdue_enrollment_whose_status_column_is_still_stale(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['name' => 'Stale Status Course', 'fee' => 7500]);
        $student->courses()->attach($course->id, [
            'enrolled_at' => now()->subDays(10),
            'due_date' => now()->subDays(6),
            // Deliberately still "active" - nothing has refreshed this
            // enrollment since it went overdue.
            'status' => 'active',
            'fee' => 7500,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Stale Status Course · ₦7,500.00');

        $this->assertDatabaseHas('course_student', [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'status' => 'locked',
            'locked_reason' => 'overdue_balance',
        ]);
    }

    public function test_a_locked_enrollments_balance_is_excluded_from_pending_payments(): void
    {
        $user = User::factory()->create();
        $activeStudent = Student::factory()->create();
        $activeCourse = Course::factory()->create(['fee' => 1000]);
        $activeStudent->courses()->attach($activeCourse->id, ['enrolled_at' => now(), 'status' => 'active', 'fee' => 1000]);

        $lockedStudent = Student::factory()->create();
        $lockedCourse = Course::factory()->create(['fee' => 9000]);
        $lockedStudent->courses()->attach($lockedCourse->id, [
            'enrolled_at' => now(),
            'due_date' => now()->subDays(2),
            'status' => 'locked',
            'locked_reason' => 'overdue_balance',
            'fee' => 9000,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        // Only the active student's ₦1,000 counts toward Pending Payments -
        // the locked student's ₦9,000 belongs to Locked Balance instead, so
        // the total must not be their combined ₦10,000.
        $response->assertSee('1,000.00');
        $response->assertDontSee('10,000.00');
    }

    public function test_dashboard_shows_zeroes_when_there_is_no_data(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('₦0.00', false);
    }

    public function test_dashboard_has_a_student_search_bar(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee(route('students.index'), false);
        $response->assertSee('name="search"', false);
    }

    public function test_dashboard_lists_students_with_outstanding_balances(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Chidinma Eze']);
        $course = Course::factory()->create(['fee' => 1000]);
        $student->courses()->attach($course->id, [
            'enrolled_at' => now(),
            'due_date' => now()->addDays(3),
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Outstanding Payments');
        $response->assertSee('Chidinma Eze');
        $response->assertSee('1,000.00');
    }

    public function test_dashboard_lists_completed_enrollments_with_an_outstanding_balance(): void
    {
        // Training completion no longer implies payment is cleared, so a
        // completed-but-unpaid enrollment must still surface here.
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Completed But Owing']);
        $course = Course::factory()->create(['fee' => 500]);
        $student->courses()->attach($course->id, [
            'enrolled_at' => now(),
            'due_date' => now()->addDays(3),
            'status' => 'completed',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Outstanding Payments');
        $response->assertSee('Completed But Owing');
        $response->assertSee('500.00');
    }

    public function test_dashboard_does_not_list_fully_paid_enrollments_as_outstanding(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Fully Paid Student']);
        $course = Course::factory()->create(['fee' => 500]);
        $student->courses()->attach($course->id, [
            'enrolled_at' => now(),
            'due_date' => now()->addDays(3),
            'status' => 'active',
        ]);
        Payment::factory()->create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'amount' => 500,
            'status' => 'paid',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertDontSee('Outstanding Payments');
    }

    public function test_dashboard_shows_outstanding_payments_as_upcoming_and_locked_count_boxes(): void
    {
        // Once an enrollment actually goes overdue the system locks it on
        // its own (Enrollment::applyLockingRules()), so there's no
        // separate "overdue" state to show here - just still-active
        // students who owe money (Upcoming) and the ones already locked
        // over it (Locked), combined in one widget instead of two.
        $user = User::factory()->create();
        $upcoming = Student::factory()->create(['name' => 'Upcoming Payer']);
        $upcomingCourse = Course::factory()->create(['fee' => 2000]);
        $upcoming->courses()->attach($upcomingCourse->id, [
            'enrolled_at' => now(),
            'due_date' => now()->addDays(3),
            'status' => 'active',
        ]);

        $locked = Student::factory()->create(['name' => 'Locked Payer']);
        $lockedCourse = Course::factory()->create(['fee' => 1000]);
        $locked->courses()->attach($lockedCourse->id, [
            'enrolled_at' => now(),
            'due_date' => now()->subDays(2),
            'status' => 'locked',
            'locked_reason' => 'overdue_balance',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Outstanding Payments');
        $response->assertSeeInOrder(['Upcoming', '1']);
        $response->assertSeeInOrder(['Locked', '1']);
        $response->assertSee('Upcoming Payer');
        $response->assertSee('Locked Payer');
    }

    public function test_dashboard_does_not_double_count_a_locked_enrollment_as_upcoming(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Only Locked']);
        $course = Course::factory()->create(['fee' => 1000]);
        $student->courses()->attach($course->id, [
            'enrolled_at' => now(),
            'due_date' => now()->subDays(2),
            'status' => 'locked',
            'locked_reason' => 'overdue_balance',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeInOrder(['Locked', '1']);
        $response->assertDontSee('Upcoming');
    }

    public function test_dashboard_shows_student_training_progress(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Tobi Fashola']);
        $course = Course::factory()->create(['name' => 'Two Week Program', 'duration_weeks' => 2]);
        $student->courses()->attach($course->id, [
            'enrolled_at' => now(),
            'due_date' => now()->addDays(3),
            'status' => 'active',
        ]);
        for ($day = 1; $day <= 3; $day++) {
            Attendance::factory()->create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'date' => now()->subDays($day)->toDateString(),
                'status' => 'present',
                'duration' => 1,
            ]);
        }

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Student Training Progress');
        $response->assertSee('Training Overview');
        $response->assertSee('Overall Progress');
        $response->assertSee('Tobi Fashola');
        $response->assertSee('Two Week Program');
        // 2-week program = 10 required days, 3 completed, 7 remaining, 30%.
        $response->assertSee('30%');
        $response->assertSee('Active');
    }

    public function test_dashboard_shows_a_student_who_has_not_checked_in_today_as_absent(): void
    {
        $this->travelTo(Carbon::parse('next Monday')->setTime(10, 0));

        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Ngozi Chukwu']);
        $course = Course::factory()->create(['name' => 'Weekday Program', 'schedule' => 'weekday']);
        $student->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Click to view names');
        $response->assertSee('Ngozi Chukwu');
        $response->assertSee('Weekday Program');
    }

    public function test_the_present_tile_still_shows_as_zero_when_nobody_has_checked_in_yet(): void
    {
        $this->travelTo(Carbon::parse('next Monday')->setTime(10, 0));

        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['schedule' => 'weekday']);
        $student->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeInOrder(['Present', '0']);
        $response->assertSee('No one has checked in yet today.');
    }

    public function test_checking_in_moves_a_student_from_absent_to_present(): void
    {
        $this->travelTo(Carbon::parse('next Monday')->setTime(10, 0));

        $user = User::factory()->create();
        $instructor = Instructor::factory()->create(['name' => 'Instructor A']);
        $student = Student::factory()->create(['name' => 'Ajayi Sulaiman']);
        $course = Course::factory()->create(['name' => 'Weekday Program', 'schedule' => 'weekday']);
        $student->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active']);
        Attendance::factory()->create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'instructor_id' => $instructor->id,
            'date' => today()->toDateString(),
            'status' => 'present',
            'type' => 'practical',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Ajayi Sulaiman');
        $response->assertSee('Practical Training');
        $response->assertSee('Instructor A');
        $response->assertSee('Checked in');
    }

    public function test_the_absent_tile_shows_zero_once_everyone_expected_has_checked_in(): void
    {
        $this->travelTo(Carbon::parse('next Monday')->setTime(10, 0));

        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['schedule' => 'weekday']);
        $student->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active']);
        Attendance::factory()->create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'date' => today()->toDateString(),
            'status' => 'present',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeInOrder(['Absent', '0']);
        $response->assertSee('Everyone expected today has checked in.');
    }

    public function test_the_absent_tile_ignores_students_whose_course_does_not_meet_today(): void
    {
        $this->travelTo(Carbon::parse('next Monday')->setTime(10, 0));

        $user = User::factory()->create();

        // Expected today, so the widget actually renders and this test
        // can check who does and doesn't end up in its Absent count.
        $weekdayStudent = Student::factory()->create(['name' => 'Weekday Student']);
        $weekdayCourse = Course::factory()->create(['schedule' => 'weekday']);
        $weekdayStudent->courses()->attach($weekdayCourse->id, ['enrolled_at' => now(), 'status' => 'active']);

        $weekendStudent = Student::factory()->create(['name' => 'Weekend Only Student']);
        $weekendCourse = Course::factory()->create(['name' => 'Weekend Program', 'schedule' => 'weekend']);
        $weekendStudent->courses()->attach($weekendCourse->id, ['enrolled_at' => now(), 'status' => 'active']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        // Monday isn't a weekend-schedule training day, so only the
        // weekday student is expected, and only they show up as absent -
        // the count of 1 (not 2) is what actually proves the exclusion,
        // since the weekend student's name can still legitimately appear
        // elsewhere on the dashboard (e.g. Student Training Progress).
        $response->assertSeeInOrder(['Absent', '1', 'Weekday Student']);
    }

    public function test_the_absent_tile_shows_a_count_of_distinct_students(): void
    {
        $this->travelTo(Carbon::parse('next Monday')->setTime(10, 0));

        $user = User::factory()->create();
        $course = Course::factory()->create(['schedule' => 'weekday']);

        $first = Student::factory()->create();
        $first->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active']);

        $second = Student::factory()->create();
        $second->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeInOrder(['Absent', '2']);
    }

    public function test_nobody_is_expected_on_sunday(): void
    {
        $this->travelTo(Carbon::parse('next Sunday')->setTime(10, 0));

        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['schedule' => 'weekday']);
        $student->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        // The school is closed Sundays, so even an otherwise-expected
        // weekday student isn't counted as absent - but the widget itself
        // still shows, same as any other day.
        $response->assertSeeInOrder(["Today's Attendance", 'Present', '0', 'Absent', '0']);
    }

    public function test_dashboard_always_shows_the_attendance_widget_even_with_nothing_to_show(): void
    {
        $this->travelTo(Carbon::parse('next Monday')->setTime(10, 0));

        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        // Staff shouldn't have to wonder whether the dashboard broke - the
        // widget is always there, it just shows 0/0 when there's genuinely
        // nothing to report.
        $response->assertSeeInOrder(["Today's Attendance", 'Present', '0', 'Absent', '0']);
    }

    public function test_dashboard_shows_completed_training_status(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['duration_weeks' => 1]);
        $student->courses()->attach($course->id, [
            'enrolled_at' => now(),
            'due_date' => now()->addDays(2),
            'status' => 'completed',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Completed');
    }

    public function test_dashboard_shows_expired_training_status_for_locked_enrollments(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create(['duration_weeks' => 1]);
        $student->courses()->attach($course->id, [
            'enrolled_at' => now(),
            'due_date' => now()->subDays(2),
            'status' => 'locked',
            'locked_reason' => 'overdue_balance',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Expired');
    }

    public function test_dashboard_lists_locked_students_with_their_lock_reason(): void
    {
        $user = User::factory()->create();
        $overdueStudent = Student::factory()->create(['name' => 'Overdue Student']);
        $overdueCourse = Course::factory()->create(['fee' => 15000]);
        $overdueStudent->courses()->attach($overdueCourse->id, [
            'enrolled_at' => now(),
            'due_date' => now()->subDays(2),
            'status' => 'locked',
            'locked_reason' => 'overdue_balance',
        ]);
        $expiredStudent = Student::factory()->create(['name' => 'Expired Student']);
        $expiredCourse = Course::factory()->create();
        $expiredStudent->courses()->attach($expiredCourse->id, [
            'enrolled_at' => now()->subMonths(3),
            'due_date' => now()->addDays(30),
            'status' => 'locked',
            'locked_reason' => 'training_period_expired',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Locked Students');
        $response->assertSee('Overdue Student');
        $response->assertSee('Overdue Balance');
        $response->assertSee('15,000.00');
        $response->assertSee('Expired Student');
        $response->assertSee('Training Period Expired');
        $response->assertSeeInOrder(['Locked', '2']);
    }

    public function test_dashboard_does_not_show_the_locked_students_section_when_nobody_is_locked(): void
    {
        $user = User::factory()->create();
        Student::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertDontSee('Locked Students');
    }

    public function test_dashboard_only_shows_the_reactivate_link_to_directors_for_expired_training_period_locks(): void
    {
        $director = User::factory()->director()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $student = Student::factory()->create();
        $course = Course::factory()->create();
        $student->courses()->attach($course->id, [
            'enrolled_at' => now()->subMonths(3),
            'due_date' => now()->addDays(30),
            'status' => 'locked',
            'locked_reason' => 'training_period_expired',
        ]);
        $overdueStudent = Student::factory()->create();
        $overdueCourse = Course::factory()->create();
        $overdueStudent->courses()->attach($overdueCourse->id, [
            'enrolled_at' => now(),
            'due_date' => now()->subDays(2),
            'status' => 'locked',
            'locked_reason' => 'overdue_balance',
        ]);

        $directorResponse = $this->actingAs($director)->get('/dashboard');
        $directorResponse->assertOk();
        $directorResponse->assertSee('Reactivate');

        $adminResponse = $this->actingAs($admin)->get('/dashboard');
        $adminResponse->assertOk();
        $adminResponse->assertDontSee('Reactivate');
    }

    public function test_dashboard_shows_a_service_in_progress_with_a_tracked_turnaround(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Jane Roe']);
        $service = Service::factory()->create(['name' => "Driver's License Processing", 'processing_days' => 30]);
        $student->studentServices()->create([
            'service_id' => $service->id,
            'price' => $service->price,
            'processing_status' => 'processing',
            'processing_started_at' => now()->subDays(15),
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Service Processing');
        $response->assertSee('Jane Roe');
        $response->assertSee("Driver's License Processing");
        $response->assertSee('50%');
    }

    public function test_dashboard_does_not_crash_on_a_processing_service_with_no_started_at(): void
    {
        // Data inconsistency (e.g. legacy data predating processing_started_at
        // always being stamped alongside processing_status) must degrade
        // gracefully rather than 500 the whole dashboard.
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'No Start Date']);
        $service = Service::factory()->create(['processing_days' => 30]);
        $student->studentServices()->create([
            'service_id' => $service->id,
            'price' => $service->price,
            'processing_status' => 'processing',
            'processing_started_at' => null,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('No Start Date');
    }

    public function test_dashboard_flags_overdue_service_processing(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $service = Service::factory()->create(['processing_days' => 30]);
        $student->studentServices()->create([
            'service_id' => $service->id,
            'price' => $service->price,
            'processing_status' => 'processing',
            'processing_started_at' => now()->subDays(45),
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Overdue');
    }

    public function test_dashboard_does_not_show_a_service_with_no_tracked_turnaround(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $service = Service::factory()->create(['name' => "Learner's Permit", 'processing_days' => null]);
        $student->studentServices()->create([
            'service_id' => $service->id,
            'price' => $service->price,
            'processing_status' => 'processing',
            'processing_started_at' => now(),
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertDontSee('Service Processing');
    }

    public function test_dashboard_does_not_show_completed_or_not_started_service_processing(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $service = Service::factory()->create(['processing_days' => 30]);
        $student->studentServices()->create([
            'service_id' => $service->id,
            'price' => $service->price,
            'processing_status' => 'completed',
            'processing_started_at' => now()->subDays(31),
        ]);
        $otherService = Service::factory()->create(['processing_days' => 30]);
        $student->studentServices()->create([
            'service_id' => $otherService->id,
            'price' => $otherService->price,
            'processing_status' => 'not_started',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertDontSee('Service Processing');
    }

    protected function attendDays(Student $student, Course $course, int $days): void
    {
        for ($i = 0; $i < $days; $i++) {
            Attendance::factory()->create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'status' => 'present',
                'duration' => 1,
                'date' => now()->subDays($days - $i)->toDateString(),
            ]);
        }
    }

    public function test_dashboard_shows_upgrade_window_stat_boxes_with_correct_counts_and_modal_contents(): void
    {
        $director = User::factory()->director()->create();
        $twoWeek = Course::factory()->create(['name' => 'Two Week Program', 'duration_weeks' => 2, 'course_type' => 'manual', 'schedule' => 'weekday', 'status' => 'active']);
        $threeWeek = Course::factory()->create(['duration_weeks' => 3, 'course_type' => 'manual', 'schedule' => 'weekday', 'status' => 'active']);
        Course::factory()->create(['duration_weeks' => 4, 'course_type' => 'manual', 'schedule' => 'weekday', 'status' => 'active']);

        $eligible = Student::factory()->create(['name' => 'John A']);
        $eligible->courses()->attach($threeWeek->id, ['enrolled_at' => now(), 'status' => 'active', 'fee' => $threeWeek->fee]);
        $this->attendDays($eligible, $threeWeek, 2);

        $lastDay = Student::factory()->create(['name' => 'David C']);
        $lastDay->courses()->attach($threeWeek->id, ['enrolled_at' => now(), 'status' => 'active', 'fee' => $threeWeek->fee]);
        $this->attendDays($lastDay, $threeWeek, 5);

        $closed = Student::factory()->create(['name' => 'Sarah D']);
        $closed->courses()->attach($twoWeek->id, ['enrolled_at' => now(), 'status' => 'active', 'fee' => $twoWeek->fee]);
        $this->attendDays($closed, $twoWeek, 6);

        $response = $this->actingAs($director)->get('/dashboard');

        $response->assertOk();

        // Two compact count boxes, not a table of names directly on the page.
        $response->assertSee('Eligible for Upgrade');
        $response->assertSee('Upgrade Window Closed');

        // Eligible modal: both John (still days left) and David (last day).
        $response->assertSee('John A');
        $response->assertSee('David C');
        $response->assertSee('Closes today');

        // Closed modal: Sarah's window ended, but she's still listed (behind
        // the click, not directly on the page) rather than dropped entirely.
        $response->assertSee('Sarah D');
    }

    public function test_dashboard_does_not_count_an_enrollment_with_no_longer_programme_to_upgrade_into(): void
    {
        $user = User::factory()->create();
        $fourWeek = Course::factory()->create(['duration_weeks' => 4, 'status' => 'active']);
        $student = Student::factory()->create(['name' => 'Already Longest']);
        $student->courses()->attach($fourWeek->id, ['enrolled_at' => now(), 'status' => 'active', 'fee' => $fourWeek->fee]);
        $this->attendDays($student, $fourWeek, 2);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertViewHas('upgradeEligible', fn ($upgradeEligible) => $upgradeEligible->isEmpty());
        $response->assertViewHas('upgradeClosed', fn ($upgradeClosed) => $upgradeClosed->isEmpty());
    }

    public function test_dashboard_keeps_counting_an_enrollment_long_after_its_upgrade_window_closed(): void
    {
        $user = User::factory()->create();
        $twoWeek = Course::factory()->create(['duration_weeks' => 2, 'course_type' => 'manual', 'schedule' => 'weekday', 'status' => 'active']);
        Course::factory()->create(['duration_weeks' => 4, 'course_type' => 'manual', 'schedule' => 'weekday', 'status' => 'active']);
        $student = Student::factory()->create(['name' => 'Long Since Closed']);
        $student->courses()->attach($twoWeek->id, ['enrolled_at' => now(), 'status' => 'active', 'fee' => $twoWeek->fee]);
        $this->attendDays($student, $twoWeek, 10);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Upgrade Window Closed');
        $response->assertSee('Long Since Closed');
        $response->assertViewHas('upgradeEligible', fn ($upgradeEligible) => $upgradeEligible->isEmpty());
    }

    public function test_a_director_gets_a_direct_upgrade_link_from_the_dashboard(): void
    {
        $director = User::factory()->director()->create();
        $secretary = User::factory()->secretary()->create();
        $twoWeek = Course::factory()->create(['duration_weeks' => 2, 'course_type' => 'manual', 'schedule' => 'weekday', 'status' => 'active']);
        Course::factory()->create(['duration_weeks' => 4, 'course_type' => 'manual', 'schedule' => 'weekday', 'status' => 'active']);
        $student = Student::factory()->create();
        $student->courses()->attach($twoWeek->id, ['enrolled_at' => now(), 'status' => 'active', 'fee' => $twoWeek->fee]);
        $enrollment = $student->courses()->where('course_id', $twoWeek->id)->first()->pivot;
        $this->attendDays($student, $twoWeek, 1);

        $directorResponse = $this->actingAs($director)->get('/dashboard');
        $directorResponse->assertOk();
        $directorResponse->assertSee(route('enrollments.upgrade.create', $enrollment->id), false);

        $secretaryResponse = $this->actingAs($secretary)->get('/dashboard');
        $secretaryResponse->assertOk();
        $secretaryResponse->assertDontSee(route('enrollments.upgrade.create', $enrollment->id), false);
    }

    public function test_dashboard_greets_the_user_by_first_name_and_time_of_day(): void
    {
        $this->travelTo(now()->setTime(9, 0));
        $user = User::factory()->create(['name' => 'Ada Okafor']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeInOrder(['Good Morning', 'Ada']);
    }

    public function test_dashboard_greets_with_good_afternoon_and_good_evening_at_the_right_times(): void
    {
        $user = User::factory()->create();

        $this->travelTo(now()->setTime(14, 0));
        $this->actingAs($user)->get('/dashboard')->assertSee('Good Afternoon');

        $this->travelTo(now()->setTime(20, 0));
        $this->actingAs($user)->get('/dashboard')->assertSee('Good Evening');
    }

    public function test_dashboard_shows_the_kpi_cards(): void
    {
        $user = User::factory()->create();
        Student::factory()->create(['status' => 'active']);
        Student::factory()->create(['status' => 'withdrawn']);
        Vehicle::factory()->create(['status' => 'active']);
        Vehicle::factory()->create(['status' => 'inactive']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Active Students');
        $response->assertSee('Training Today');
        $response->assertSee('Pending Payments');
        $response->assertSee('Completed Training');
        $response->assertSee('Active Vehicles');
        $response->assertSee('Certificates Due');
    }

    public function test_the_active_students_kpi_only_counts_active_students(): void
    {
        $user = User::factory()->create();
        Student::factory()->count(3)->create(['status' => 'active']);
        Student::factory()->create(['status' => 'withdrawn']);
        Student::factory()->create(['status' => 'completed']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeInOrder(['Active Students', '3']);
    }

    public function test_the_active_vehicles_kpi_only_counts_active_vehicles(): void
    {
        $user = User::factory()->create();
        Vehicle::factory()->count(2)->create(['status' => 'active']);
        Vehicle::factory()->create(['status' => 'inactive']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeInOrder(['Active Vehicles', '2']);
    }

    public function test_the_certificates_due_kpi_counts_completed_enrollments_without_a_certificate(): void
    {
        $user = User::factory()->create();

        $withCertificate = Student::factory()->create();
        $courseA = Course::factory()->create();
        $withCertificate->courses()->attach($courseA->id, ['enrolled_at' => now(), 'status' => 'completed', 'fee' => 1000]);
        Certificate::factory()->create(['student_id' => $withCertificate->id, 'course_id' => $courseA->id]);

        $withoutCertificate = Student::factory()->create();
        $courseB = Course::factory()->create();
        $withoutCertificate->courses()->attach($courseB->id, ['enrolled_at' => now(), 'status' => 'completed', 'fee' => 1000]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeInOrder(['Certificates Due', '1']);
    }

    public function test_the_pending_payments_kpi_sums_every_outstanding_enrollment_balance(): void
    {
        $user = User::factory()->create();
        $studentA = Student::factory()->create();
        $courseA = Course::factory()->create();
        $studentA->courses()->attach($courseA->id, ['enrolled_at' => now(), 'status' => 'active', 'fee' => 1000]);
        $studentB = Student::factory()->create();
        $courseB = Course::factory()->create();
        $studentB->courses()->attach($courseB->id, ['enrolled_at' => now(), 'status' => 'active', 'fee' => 2500]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('3,500.00');
    }

    public function test_todays_operations_panel_shows_todays_activity(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $course = Course::factory()->create();
        $instructor = Instructor::factory()->create();
        $vehicle = Vehicle::factory()->create();
        Attendance::factory()->create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'instructor_id' => $instructor->id,
            'vehicle_id' => $vehicle->id,
            'date' => today(),
            'status' => 'present',
        ]);
        // Not counted: a login from a different day.
        Attendance::factory()->create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'date' => today()->subDay(),
            'status' => 'present',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee("Today's Operations");
        $response->assertSeeInOrder(['1', 'Student(s) Trained Today']);
        $response->assertSeeInOrder(['1', 'Instructor(s) Active Today']);
        // Training Session(s) Logged and Vehicle(s) In Use Today were
        // dropped from this panel - they duplicated rows already in the
        // At a Glance Training & Operations tile with the same value and
        // the same link destination. "Vehicle(s) In Use Today" is the
        // exact label At a Glance still uses, so assert it now appears
        // only there (once), not also in this panel.
        $response->assertDontSee('Training Session(s) Logged');
        $this->assertSame(1, substr_count($response->getContent(), 'Vehicle(s) In Use Today'));
    }

    public function test_todays_operations_flags_students_approaching_completion_and_locked_students(): void
    {
        $user = User::factory()->create();

        $nearlyDone = Student::factory()->create();
        $course = Course::factory()->create(['duration_weeks' => 1]);
        $nearlyDone->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active', 'fee' => 1000]);
        for ($day = 1; $day <= 3; $day++) {
            Attendance::factory()->create([
                'student_id' => $nearlyDone->id,
                'course_id' => $course->id,
                'date' => now()->subDays($day)->toDateString(),
                'status' => 'present',
                'duration' => 1,
            ]);
        }

        $locked = Student::factory()->create();
        $lockedCourse = Course::factory()->create();
        $locked->courses()->attach($lockedCourse->id, [
            'enrolled_at' => now(),
            'due_date' => now()->subDays(2),
            'status' => 'locked',
            'locked_reason' => 'overdue_balance',
            'fee' => 1000,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeInOrder(['1', 'Approaching Completion']);
        $response->assertSeeInOrder(['1', 'Student(s) Locked']);

        // The "Approaching Completion" tile must open a modal listing the
        // flagged student(s) by name, not link off to the full unfiltered
        // Training Progress list.
        $response->assertSee('approaching-completion-modal');
        $response->assertSee($nearlyDone->name);
    }

    public function test_a_director_sees_the_pending_approvals_count_on_the_dashboard(): void
    {
        $director = User::factory()->director()->create();
        DiscountRequest::factory()->create();
        StudentCorrectionRequest::factory()->create();
        AssessmentRequest::factory()->create();

        $response = $this->actingAs($director)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeInOrder(['3', 'Approval(s) Pending']);
    }

    public function test_a_secretary_does_not_see_the_pending_approvals_link(): void
    {
        $secretary = User::factory()->secretary()->create();
        DiscountRequest::factory()->create();

        $response = $this->actingAs($secretary)->get('/dashboard');

        $response->assertOk();
        $response->assertDontSee('Approval(s) Pending');
    }

    public function test_a_director_sees_the_locked_balance_hero_tile_with_the_total_owed(): void
    {
        $director = User::factory()->create();
        $course = Course::factory()->create(['fee' => 100, 'duration_weeks' => 4]);
        $student = Student::factory()->create();
        $course->students()->attach($student->id, [
            'enrolled_at' => now()->subDays(10)->toDateString(),
            'due_date' => now()->subDays(6)->toDateString(),
            'status' => 'active',
        ]);
        Enrollment::where('student_id', $student->id)->where('course_id', $course->id)->firstOrFail()->refreshStatus();

        $response = $this->actingAs($director)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Locked Balance');
        $response->assertSee('₦100.00', false);
    }

    public function test_a_directors_eight_hero_tiles_fill_two_even_rows(): void
    {
        $director = User::factory()->create();

        $response = $this->actingAs($director)->get('/dashboard');

        $response->assertOk();
        // A director always sees exactly 8 hero tiles (Locked Balance,
        // Training Expired, Total Students, Walk-in Students, Training
        // Today, Paid Today, Certificates Issued, Pending Approvals) -
        // 4 columns divides that into two full rows with no gap, unlike
        // 6 columns which would leave the last row mostly empty.
        $response->assertDontSee('lg:grid-cols-6', false);
        $response->assertSee('lg:grid-cols-4', false);
    }

    public function test_a_secretarys_seven_hero_tiles_fill_a_row_of_four(): void
    {
        $secretary = User::factory()->secretary()->create();

        $response = $this->actingAs($secretary)->get('/dashboard');

        $response->assertOk();
        // A secretary sees Locked Balance (same as a director) but not
        // Pending Approvals, so their 7 tiles land on the same 4-column
        // layout a director's 8 do.
        $response->assertSee('lg:grid-cols-4', false);
    }

    public function test_a_director_sees_the_pending_approvals_hero_tile(): void
    {
        $director = User::factory()->create();
        DiscountRequest::factory()->create(['status' => 'pending']);

        $response = $this->actingAs($director)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Pending Approvals');
        $response->assertSee('request awaiting review');
    }

    public function test_a_secretary_does_not_see_the_pending_approvals_hero_tile(): void
    {
        $secretary = User::factory()->secretary()->create();

        $response = $this->actingAs($secretary)->get('/dashboard');

        $response->assertOk();
        $response->assertDontSee('Pending Approvals');
    }

    public function test_the_locked_balance_hero_tile_excludes_students_locked_for_an_expired_training_period(): void
    {
        $director = User::factory()->create();
        $overdueCourse = Course::factory()->create(['fee' => 100, 'duration_weeks' => 4]);
        $overdueStudent = Student::factory()->create();
        $overdueCourse->students()->attach($overdueStudent->id, [
            'enrolled_at' => now()->subDays(10)->toDateString(),
            'due_date' => now()->subDays(6)->toDateString(),
            'status' => 'active',
        ]);
        Enrollment::where('student_id', $overdueStudent->id)->where('course_id', $overdueCourse->id)->firstOrFail()->refreshStatus();

        $expiredCourse = Course::factory()->create(['fee' => 5000]);
        $expiredStudent = Student::factory()->create();
        $expiredCourse->students()->attach($expiredStudent->id, [
            'enrolled_at' => now()->subMonths(3),
            'due_date' => now()->addDays(30),
            'status' => 'locked',
            'locked_reason' => 'training_period_expired',
        ]);

        $response = $this->actingAs($director)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Locked Balance');
        // Only the overdue-balance student's ₦100 counts toward the tile -
        // the expired-training-period student's ₦5,000 balance must not be
        // folded in, since that lock has nothing to do with unpaid fees.
        $response->assertSee('₦100.00', false);
        $response->assertSee('student locked out for balance');
    }

    public function test_the_locked_balance_modal_only_lists_students_locked_for_an_overdue_balance(): void
    {
        $director = User::factory()->create();
        $overdueCourse = Course::factory()->create(['fee' => 100, 'duration_weeks' => 4]);
        $overdueStudent = Student::factory()->create(['name' => 'Overdue Student']);
        $overdueCourse->students()->attach($overdueStudent->id, [
            'enrolled_at' => now()->subDays(10)->toDateString(),
            'due_date' => now()->subDays(6)->toDateString(),
            'status' => 'active',
        ]);
        Enrollment::where('student_id', $overdueStudent->id)->where('course_id', $overdueCourse->id)->firstOrFail()->refreshStatus();

        $expiredCourse = Course::factory()->create();
        $expiredStudent = Student::factory()->create(['name' => 'Expired Student']);
        $expiredCourse->students()->attach($expiredStudent->id, [
            'enrolled_at' => now()->subMonths(3),
            'due_date' => now()->addDays(30),
            'status' => 'locked',
            'locked_reason' => 'training_period_expired',
        ]);

        $response = $this->actingAs($director)->get('/dashboard');

        $response->assertOk();
        // The tile's own modal must not mix in the other lock reason -
        // that was the bug: clicking "Locked Balance" opened a list that
        // still showed training-period-expired students alongside it.
        $html = $response->getContent();
        $modalStart = strpos($html, 'id="locked-balance-modal"');
        $modalEnd = strpos($html, 'id="', $modalStart + 1);
        $modalHtml = substr($html, $modalStart, $modalEnd - $modalStart);

        $this->assertStringContainsString('Overdue Student', $modalHtml);
        $this->assertStringNotContainsString('Expired Student', $modalHtml);
    }

    public function test_a_secretary_sees_the_locked_balance_hero_tile(): void
    {
        $secretary = User::factory()->secretary()->create();
        $course = Course::factory()->create(['fee' => 100, 'duration_weeks' => 4]);
        $student = Student::factory()->create();
        $course->students()->attach($student->id, [
            'enrolled_at' => now()->subDays(10)->toDateString(),
            'due_date' => now()->subDays(6)->toDateString(),
            'status' => 'active',
        ]);
        Enrollment::where('student_id', $student->id)->where('course_id', $course->id)->firstOrFail()->refreshStatus();

        $response = $this->actingAs($secretary)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Locked Balance');
        $response->assertSee('₦100.00', false);
    }

    public function test_the_training_expired_hero_tile_counts_only_expired_training_period_locks(): void
    {
        $director = User::factory()->create();
        $overdueCourse = Course::factory()->create(['fee' => 100, 'duration_weeks' => 4]);
        $overdueStudent = Student::factory()->create();
        $overdueCourse->students()->attach($overdueStudent->id, [
            'enrolled_at' => now()->subDays(10)->toDateString(),
            'due_date' => now()->subDays(6)->toDateString(),
            'status' => 'active',
        ]);
        Enrollment::where('student_id', $overdueStudent->id)->where('course_id', $overdueCourse->id)->firstOrFail()->refreshStatus();

        $expiredCourse = Course::factory()->create();
        $expiredStudent = Student::factory()->create();
        $expiredCourse->students()->attach($expiredStudent->id, [
            'enrolled_at' => now()->subMonths(3),
            'due_date' => now()->addDays(30),
            'status' => 'locked',
            'locked_reason' => 'training_period_expired',
        ]);

        $response = $this->actingAs($director)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Training Expired');
        $response->assertSee('student past the training period');
        $response->assertSeeInOrder(['Training Expired', '1']);
    }

    public function test_the_training_expired_modal_only_lists_students_locked_for_an_expired_training_period(): void
    {
        $director = User::factory()->create();
        $overdueCourse = Course::factory()->create(['fee' => 100, 'duration_weeks' => 4]);
        $overdueStudent = Student::factory()->create(['name' => 'Overdue Student']);
        $overdueCourse->students()->attach($overdueStudent->id, [
            'enrolled_at' => now()->subDays(10)->toDateString(),
            'due_date' => now()->subDays(6)->toDateString(),
            'status' => 'active',
        ]);
        Enrollment::where('student_id', $overdueStudent->id)->where('course_id', $overdueCourse->id)->firstOrFail()->refreshStatus();

        $expiredCourse = Course::factory()->create();
        $expiredStudent = Student::factory()->create(['name' => 'Expired Student']);
        $expiredCourse->students()->attach($expiredStudent->id, [
            'enrolled_at' => now()->subMonths(3),
            'due_date' => now()->addDays(30),
            'status' => 'locked',
            'locked_reason' => 'training_period_expired',
        ]);

        $response = $this->actingAs($director)->get('/dashboard');

        $response->assertOk();
        $html = $response->getContent();
        $modalStart = strpos($html, 'id="training-expired-modal"');
        $modalEnd = strpos($html, 'id="', $modalStart + 1);
        $modalHtml = substr($html, $modalStart, $modalEnd - $modalStart);

        $this->assertStringContainsString('Expired Student', $modalHtml);
        $this->assertStringNotContainsString('Overdue Student', $modalHtml);
    }

    public function test_a_secretary_also_sees_the_training_expired_hero_tile(): void
    {
        $secretary = User::factory()->secretary()->create();
        $course = Course::factory()->create();
        $student = Student::factory()->create();
        $course->students()->attach($student->id, [
            'enrolled_at' => now()->subMonths(3),
            'due_date' => now()->addDays(30),
            'status' => 'locked',
            'locked_reason' => 'training_period_expired',
        ]);

        $response = $this->actingAs($secretary)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Training Expired');
    }

    public function test_dashboard_lists_a_pending_learners_permit_request(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Pending Permit']);
        $service = Service::factory()->create(['name' => "Learner's Permit", 'price' => 6000]);
        $student->studentServices()->create(['service_id' => $service->id, 'price' => 6000, 'processing_status' => 'not_started']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee("Learner's Permit Requests");
        $response->assertSee('Pending Permit');
        $response->assertSee('Mark Obtained');
    }

    public function test_dashboard_does_not_list_an_already_obtained_learners_permit(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Already Obtained']);
        $service = Service::factory()->create(['name' => "Learner's Permit", 'price' => 6000]);
        // Paid in full so this doesn't also surface in the Revenue Leakage widget.
        $student->studentServices()->create(['service_id' => $service->id, 'price' => 0, 'processing_status' => 'completed']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        // The whole partial - heading and every row in it, including this
        // student - lives behind this one isNotEmpty() guard, so asserting
        // the heading is absent already proves the student isn't listed.
        // (A bare name-absence check would be a false failure now that the
        // dashboard's "Active Students" KPI tile opens a modal listing
        // every active student by name, this one included.)
        $response->assertDontSee("Learner's Permit Requests");
    }

    public function test_dashboard_does_not_list_a_pending_service_that_is_not_a_learners_permit(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Other Service Student']);
        $service = Service::factory()->create(['name' => "Driver's License Processing", 'price' => 50000]);
        $student->studentServices()->create(['service_id' => $service->id, 'price' => 50000, 'processing_status' => 'not_started']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertDontSee("Learner's Permit Requests");
    }

    public function test_dashboard_lists_a_pending_online_certificate_request(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Pending Certificate']);
        $service = Service::factory()->create(['name' => 'Online Certificate', 'price' => 20000]);
        $student->studentServices()->create(['service_id' => $service->id, 'price' => 20000, 'processing_status' => 'not_started']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Online Certificate Requests');
        $response->assertSee('Pending Certificate');
        $response->assertSee('Mark Obtained');
    }

    public function test_dashboard_does_not_list_an_already_obtained_online_certificate(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Already Certified']);
        $service = Service::factory()->create(['name' => 'Online Certificate', 'price' => 20000]);
        // Paid in full so this doesn't also surface in the Revenue Leakage widget.
        $student->studentServices()->create(['service_id' => $service->id, 'price' => 0, 'processing_status' => 'completed']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        // The whole partial - heading and every row in it, including this
        // student - lives behind this one isNotEmpty() guard, so asserting
        // the heading is absent already proves the student isn't listed.
        // (A bare name-absence check would be a false failure now that the
        // dashboard's "Active Students" KPI tile opens a modal listing
        // every active student by name, this one included.)
        $response->assertDontSee('Online Certificate Requests');
    }

    public function test_dashboard_lists_a_driving_license_charge_that_has_not_started_processing(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Not Started Yet']);
        $service = Service::factory()->create(['name' => "Driver's License Processing", 'price' => 50000, 'processing_days' => 30]);
        $student->studentServices()->create(['service_id' => $service->id, 'price' => 50000, 'processing_status' => 'not_started']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee("Driver's License Requests");
        $response->assertSee('Not Started Yet');
        $response->assertSee('Start Processing');
    }

    public function test_learners_permit_widget_stats_cover_every_charge_not_just_pending_ones(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create(['name' => "Learner's Permit", 'price' => 6000]);

        // Fully paid, still pending (not_started) - counts as "Paid".
        $fullyPaid = Student::factory()->create()->studentServices()->create(['service_id' => $service->id, 'price' => 6000]);
        $payment = Payment::factory()->create(['status' => 'paid']);
        PaymentAllocation::factory()->create(['payment_id' => $payment->id, 'allocation_type' => 'service', 'student_service_id' => $fullyPaid->id, 'amount' => 6000]);

        // Part paid, still pending - does not count as "Paid".
        $partPaid = Student::factory()->create()->studentServices()->create(['service_id' => $service->id, 'price' => 6000]);
        $partPayment = Payment::factory()->create(['status' => 'paid']);
        PaymentAllocation::factory()->create(['payment_id' => $partPayment->id, 'allocation_type' => 'service', 'student_service_id' => $partPaid->id, 'amount' => 3000]);

        // Unpaid, still pending.
        Student::factory()->create()->studentServices()->create(['service_id' => $service->id, 'price' => 6000]);

        // Already obtained - not part of the pending list below, but still
        // counted in the lifetime "Charged"/"Total Students"/"Permit
        // Obtained" tiles above it.
        Student::factory()->create()->studentServices()->create(['service_id' => $service->id, 'price' => 6000, 'processing_status' => 'completed']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeInOrder(['4', 'Total Students']);
        $response->assertSeeInOrder(['4', 'Charged']);
        $response->assertSeeInOrder(['1', 'Paid']);
        $response->assertSeeInOrder(['1', 'Permit Obtained']);
    }

    public function test_dashboard_does_not_duplicate_a_driving_license_already_shown_in_service_processing(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Already Processing']);
        $service = Service::factory()->create(['name' => "Driver's License Processing", 'price' => 50000, 'processing_days' => 30]);
        $student->studentServices()->create([
            'service_id' => $service->id,
            'price' => 50000,
            'processing_status' => 'processing',
            'processing_started_at' => now(),
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Service Processing');
        $response->assertDontSee("Driver's License Requests");
    }

    public function test_revenue_leakage_flags_an_unpaid_certificate_fee_on_a_completed_enrollment(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Leaked Certificate']);
        $course = Course::factory()->create(['fee' => 95000, 'online_certificate_fee' => 20000]);
        $student->courses()->attach($course->id, [
            'enrolled_at' => now(),
            'status' => 'completed',
            'fee' => 95000,
            'online_certificate_fee' => 20000,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Revenue Leakage');
        $response->assertSee('Leaked Certificate');
        $response->assertSee('Online Certificate — '.$course->name);
        $response->assertSeeInOrder(['Revenue Leakage', '20,000.00']);
    }

    public function test_revenue_leakage_flags_an_unpaid_completed_service(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Leaked Service']);
        $service = Service::factory()->create(['name' => "Learner's Permit", 'price' => 6000]);
        $student->studentServices()->create(['service_id' => $service->id, 'price' => 6000, 'processing_status' => 'completed']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Leaked Service');
        $response->assertSee("Learner's Permit");
        $response->assertSeeInOrder(['Revenue Leakage', '6,000.00']);
    }

    public function test_revenue_leakage_ignores_a_fully_paid_certificate_fee(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Paid In Full']);
        $course = Course::factory()->create(['fee' => 95000, 'online_certificate_fee' => 20000]);
        $student->courses()->attach($course->id, [
            'enrolled_at' => now(),
            'status' => 'completed',
            'fee' => 95000,
            'online_certificate_fee' => 20000,
        ]);
        $enrollment = $student->courses()->first()->pivot;
        Payment::factory()->create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'amount' => 115000,
            'status' => 'paid',
        ])->allocations()->create([
            'enrollment_id' => $enrollment->id,
            'allocation_type' => 'online_certificate',
            'amount' => 20000,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeInOrder(['Revenue Leakage', '0.00']);
        $response->assertDontSee('Online Certificate — '.$course->name);
    }

    public function test_revenue_leakage_ignores_a_service_still_processing(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Still Processing']);
        $service = Service::factory()->create(['name' => 'Still Processing Service', 'price' => 6000]);
        $student->studentServices()->create(['service_id' => $service->id, 'price' => 6000, 'processing_status' => 'processing']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeInOrder(['Revenue Leakage', '0.00']);
        $response->assertDontSee('Still Processing Service');
    }

    public function test_the_revenue_leakage_kpi_sums_every_leaked_balance(): void
    {
        $user = User::factory()->create();

        $studentA = Student::factory()->create();
        $courseA = Course::factory()->create(['fee' => 95000, 'student_certificate_fee' => 1000]);
        $studentA->courses()->attach($courseA->id, [
            'enrolled_at' => now(),
            'status' => 'completed',
            'fee' => 95000,
            'student_certificate_fee' => 1000,
        ]);

        $studentB = Student::factory()->create();
        $service = Service::factory()->create(['price' => 6000]);
        $studentB->studentServices()->create(['service_id' => $service->id, 'price' => 6000, 'processing_status' => 'completed']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeInOrder(['Revenue Leakage', '7,000.00']);
    }

    public function test_dashboard_does_not_flag_a_fully_paid_student_no_matter_how_long_absent(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['fee' => 50000]);
        $student = Student::factory()->create(['name' => 'Paid And Quiet']);
        $course->students()->attach($student->id, [
            'enrolled_at' => now()->subDays(60)->toDateString(),
            'status' => 'active',
        ]);
        Payment::factory()->create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'amount' => 50000,
            'status' => 'paid',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertDontSee('Flagged');
    }

    public function test_dashboard_flags_a_student_absent_well_past_the_check_in_reminder_as_at_risk(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['fee' => 50000]);
        $student = Student::factory()->create(['name' => 'Gone Quiet']);
        $course->students()->attach($student->id, [
            'enrolled_at' => now()->subDays(9)->toDateString(),
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('At-Risk Students');
        $response->assertSee('Gone Quiet');
        $response->assertSee('Medium');
        $response->assertSee('Absent 9 day(s)');
    }

    public function test_dashboard_flags_a_student_with_a_balance_due_soon_as_at_risk(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['fee' => 50000]);
        $student = Student::factory()->create(['name' => 'Due Soon']);
        $course->students()->attach($student->id, [
            'enrolled_at' => now()->toDateString(),
            'due_date' => now()->addDays(2)->toDateString(),
            'status' => 'active',
        ]);
        Attendance::factory()->create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'status' => 'present',
            'date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Due Soon');
        $response->assertSee('Payment due in 2 day(s)');
    }

    public function test_dashboard_marks_a_student_with_both_risk_signals_as_high_risk(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['fee' => 50000]);
        $student = Student::factory()->create(['name' => 'Double Trouble']);
        $course->students()->attach($student->id, [
            'enrolled_at' => now()->subDays(9)->toDateString(),
            'due_date' => now()->addDays(2)->toDateString(),
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Double Trouble');
        $response->assertSee('High');
        $response->assertSee('Absent 9 day(s) · Payment due in 2 day(s)');
    }

    public function test_dashboard_does_not_flag_a_student_who_trained_recently_with_no_balance_due(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['fee' => 50000]);
        $student = Student::factory()->create(['name' => 'On Track']);
        $course->students()->attach($student->id, [
            'enrolled_at' => now()->subDays(2)->toDateString(),
            'status' => 'active',
        ]);
        Attendance::factory()->create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'status' => 'present',
            'date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertDontSee('Flagged');
    }

    public function test_dashboard_does_not_flag_an_already_locked_enrollment_as_at_risk(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['fee' => 50000]);
        $student = Student::factory()->create(['name' => 'Already Locked']);
        $course->students()->attach($student->id, [
            'enrolled_at' => now()->subDays(20)->toDateString(),
            'due_date' => now()->subDays(6)->toDateString(),
            'status' => 'locked',
            'locked_reason' => 'overdue_balance',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertDontSee('Flagged');
    }

    public function test_the_at_risk_students_kpi_counts_flagged_enrollments(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['fee' => 50000]);
        $student = Student::factory()->create();
        $course->students()->attach($student->id, [
            'enrolled_at' => now()->subDays(9)->toDateString(),
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeInOrder(['At-Risk Students', '1']);
    }

    public function test_the_at_risk_students_kpi_is_not_capped_at_fifteen(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['fee' => 50000]);

        for ($i = 0; $i < 16; $i++) {
            $student = Student::factory()->create();
            $course->students()->attach($student->id, [
                'enrolled_at' => now()->toDateString(),
                'due_date' => now()->addDays(2)->toDateString(),
                'status' => 'active',
            ]);
        }

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertViewHas('kpis', fn (array $kpis) => $kpis['at_risk_students'] === 16);
        $response->assertViewHas('atRiskEnrollments', fn ($atRiskEnrollments) => $atRiskEnrollments->count() === 16);
    }

    public function test_the_active_instructors_stat_excludes_inactive_instructors(): void
    {
        $user = User::factory()->create();
        Instructor::factory()->create(['status' => 'active']);
        Instructor::factory()->create(['status' => 'active']);
        Instructor::factory()->create(['status' => 'inactive']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertViewHas('stats', fn (array $stats) => $stats['instructors'] === 2);
    }

    public function test_the_revenue_today_modal_shows_what_each_payment_was_for(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['name' => 'Manual Course']);
        $student = Student::factory()->create(['name' => 'Paid Today']);
        $student->courses()->attach($course->id, ['enrolled_at' => now(), 'status' => 'active', 'fee' => 50000]);
        $enrollment = $student->courses()->where('course_id', $course->id)->first()->pivot;

        $payment = Payment::factory()->create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'amount' => 50000,
            'payment_date' => today(),
            'status' => 'paid',
        ]);
        PaymentAllocation::factory()->create([
            'payment_id' => $payment->id,
            'allocation_type' => 'training',
            'enrollment_id' => $enrollment->id,
            'amount' => 50000,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeInOrder(['Paid Today', 'Training — Manual Course']);
    }

    public function test_absent_today_reads_from_the_live_roster_not_a_finalized_attendance_count(): void
    {
        $this->travelTo(Carbon::parse('next Monday')->setTime(10, 0));

        $user = User::factory()->create();
        $course = Course::factory()->create(['schedule' => 'weekday']);
        $student = Student::factory()->create();
        $student->courses()->attach($course->id, ['enrolled_at' => now()->subWeek(), 'status' => 'active', 'fee' => 50000]);

        // No Attendance row of any kind exists for today - in particular,
        // no finalized "absent" record (that only gets created by
        // app:finalize-daily-attendance once the day closes) - yet this
        // student is still expected today and hasn't checked in.
        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertViewHas('absentToday', fn ($absentToday) => $absentToday->count() === 1);
        $response->assertSeeInOrder(['Absent Today', '1']);
    }
}
