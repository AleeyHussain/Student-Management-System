<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', fn (Blueprint $t) => $t->string('abbreviation', 12)->nullable());
        Schema::table('courses', fn (Blueprint $t) => $t->unsignedInteger('fee')->default(0));
        Schema::table('vouchers', function (Blueprint $t) {
            foreach (['student_name', 'father_name', 'roll_no', 'course', 'note'] as $column) {
                $t->string($column)->nullable();
            }
            $t->unsignedInteger('other_charges')->default(0);
            $t->unsignedInteger('discount')->default(0);
            // One voucher per student, month AND course
            $t->dropUnique(['student_id', 'month']);
            $t->unique(['student_id', 'month', 'course']);
        });
    }

    public function down(): void
    {
        Schema::table('vouchers', function (Blueprint $t) {
            $t->dropUnique(['student_id', 'month', 'course']);
            $t->dropColumn(['student_name', 'father_name', 'roll_no', 'course', 'note', 'other_charges', 'discount']);
        });
        Schema::table('courses', fn (Blueprint $t) => $t->dropColumn('fee'));
        Schema::table('schools', fn (Blueprint $t) => $t->dropColumn('abbreviation'));
    }
};
