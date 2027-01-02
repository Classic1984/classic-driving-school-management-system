<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('expense_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            // Null for one of the 10 top-level groups (e.g. "Vehicle
            // Operations & Maintenance"); set for a subcategory, which is
            // the only kind of row an expense can actually be recorded
            // against - a group exists purely to organize the category
            // picker, not to be selected itself.
            $table->foreignId('parent_id')->nullable()->constrained('expense_categories')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            // Counts as incoming money rather than an outflow - see
            // Expense::incomeCategorySlugs(). Only "Investment/Saving
            // Return" is true today.
            $table->boolean('is_income')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // The CDSMS recommended taxonomy: 10 groups, each with the
        // subcategories an expense actually gets recorded against.
        // "Investment/Saving Return" isn't part of that recommendation -
        // it's folded in here as its own subcategory (see is_income above)
        // since the rest of the app already depends on that exact category
        // existing (see the old->new remap below, which deliberately keeps
        // its slug unchanged).
        $taxonomy = [
            'Vehicle Operations & Maintenance' => [
                'Fuel and diesel', 'Engine oil and lubricants', 'Vehicle servicing',
                'Tyre purchase and replacement', 'Tyre repairs and vulcanizing',
                'Battery purchase and replacement', 'Brake system repairs',
                'Suspension and steering repairs', 'Engine repairs', 'Electrical repairs',
                'Air-conditioning repairs', 'Car washing and detailing', 'Vehicle spare parts',
                'Vehicle inspection', 'Vehicle registration and renewal', 'Insurance',
                'Roadside repairs and towing',
            ],
            'Office Administration' => [
                'Office stationery', 'Printing and photocopying', 'Office equipment',
                'Computer and accessories', 'Internet subscription', 'Telephone and communication',
                'Electricity bills', 'Water bills', 'Office cleaning',
                'Office repairs and maintenance', 'Office furniture', 'Security expenses',
            ],
            'Staff & Personnel' => [
                'Staff salaries', 'Instructor allowances', 'Overtime payments',
                'Staff transportation', 'Staff feeding', 'Staff training', 'Staff uniforms',
                'Staff welfare', 'Staff medical assistance', 'Bonuses and incentives',
            ],
            'Training & Student Operations' => [
                'Training materials', 'Student handbooks', 'Training manuals',
                'Road practice expenses', 'Examination materials', 'Student practical assessment',
                'Training venue expenses', 'Student identification cards', 'Training certificates',
                'Student refreshments',
            ],
            'Government & Regulatory Expenses' => [
                'FRSC-related expenses', 'Government permits', 'Business registration and renewal',
                'Regulatory compliance', 'License processing expenses', 'Official documentation',
                'Statutory charges',
            ],
            'Marketing & Business Development' => [
                'Social media advertising', 'Facebook and Instagram promotions',
                'TikTok promotions', 'Graphic design', 'Video production',
                'Banner and billboard printing', 'Flyers and brochures', 'Website maintenance',
                'Promotional campaigns', 'Corporate relationship development',
            ],
            'Utilities & General Services' => [
                'Electricity', 'Generator fuel', 'Generator maintenance', 'Waste disposal',
                'Water supply', 'Internet services', 'Plumbing', 'Electrical installation',
                'General repairs',
            ],
            'Financial & Banking Charges' => [
                'Bank charges', 'POS transaction charges', 'Payment gateway charges',
                'Transfer fees', 'Loan interest', 'Account maintenance charges',
            ],
            'Rent & Property' => [
                'Office rent', 'Parking space rent', 'Property maintenance', 'Building repairs',
                'Painting', 'Furniture repairs', 'Security infrastructure',
            ],
            'Miscellaneous Expenses' => [
                'Emergency expenses', 'Unplanned operational expenses', 'Donations and goodwill',
                'Other approved expenses',
            ],
        ];

        $now = now();
        $groupSort = 0;

        foreach ($taxonomy as $groupName => $subcategories) {
            $groupId = DB::table('expense_categories')->insertGetId([
                'name' => $groupName,
                'slug' => Str::slug($groupName, '_'),
                'parent_id' => null,
                'sort_order' => $groupSort++,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $rowSort = 0;

            foreach ($subcategories as $subcategoryName) {
                DB::table('expense_categories')->insert([
                    'name' => $subcategoryName,
                    'slug' => Str::slug($subcategoryName, '_'),
                    'parent_id' => $groupId,
                    'sort_order' => $rowSort++,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            if ($groupName === 'Financial & Banking Charges') {
                DB::table('expense_categories')->insert([
                    'name' => 'Investment/Saving Return',
                    'slug' => 'investment_return',
                    'parent_id' => $groupId,
                    'is_income' => true,
                    'sort_order' => $rowSort,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Every pre-existing expense/budget was recorded against the old
        // fixed category list - remap each one onto the closest new
        // subcategory above so the whole history reads consistently under
        // the new taxonomy. A handful of old categories (new_car,
        // house_materials, kids, laundry, perfume, investment_saving,
        // saving) were personal-finance categories with no real business
        // equivalent in the new list, so they fall back to "Other approved
        // expenses". investment_return is deliberately left unchanged - it
        // already is a category in the new taxonomy (see above), and
        // several other places in the app (the Investment Return nav
        // link, budget-override checks) hard-code that exact slug.
        $remap = [
            'fuel' => 'fuel_and_diesel',
            'office_accessory' => 'office_equipment',
            'salary' => 'staff_salaries',
            'car_repair' => 'engine_repairs',
            'car_bodywork' => 'vehicle_spare_parts',
            'new_car' => 'other_approved_expenses',
            'new_engine' => 'engine_repairs',
            'vehicle_insurance' => 'insurance',
            'vehicle_registration' => 'vehicle_registration_and_renewal',
            'electricity' => 'electricity_bills',
            'internet' => 'internet_subscription',
            'office_tools_repair' => 'office_repairs_and_maintenance',
            'marketing' => 'promotional_campaigns',
            'food' => 'staff_feeding',
            'clothes_shoes' => 'staff_uniforms',
            'house_materials' => 'other_approved_expenses',
            'kids' => 'other_approved_expenses',
            'hospital' => 'staff_medical_assistance',
            'laboratory' => 'staff_medical_assistance',
            'debt' => 'loan_interest',
            'dssp_payment' => 'frsc_related_expenses',
            'laundry' => 'other_approved_expenses',
            'perfume' => 'other_approved_expenses',
            'investment_saving' => 'other_approved_expenses',
            'saving' => 'other_approved_expenses',
            'gift' => 'donations_and_goodwill',
            'miscellaneous' => 'other_approved_expenses',
            // office_rent and investment_return already match a new slug
            // exactly, so they're left out of this map.
        ];

        foreach ($remap as $oldSlug => $newSlug) {
            DB::table('expenses')->where('category', $oldSlug)->update(['category' => $newSlug]);

            // expense_budgets is unique on (category, month, year) - several
            // old categories can collapse onto the same new one (e.g. both
            // "hospital" and "laboratory" become "staff_medical_assistance"),
            // which would collide if a budget happens to already exist for
            // the new slug in that same month/year. Retarget row by row so
            // a collision is simply dropped (the budget already set for the
            // new category wins) instead of failing the whole migration.
            DB::table('expense_budgets')->where('category', $oldSlug)->get(['id', 'month', 'year'])
                ->each(function ($budget) use ($newSlug) {
                    $collides = DB::table('expense_budgets')
                        ->where('category', $newSlug)
                        ->where('month', $budget->month)
                        ->where('year', $budget->year)
                        ->exists();

                    if ($collides) {
                        DB::table('expense_budgets')->where('id', $budget->id)->delete();
                    } else {
                        DB::table('expense_budgets')->where('id', $budget->id)->update(['category' => $newSlug]);
                    }
                });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expense_categories');
    }
};
