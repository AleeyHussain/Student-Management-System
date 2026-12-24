<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = ['users', 'students', 'teachers', 'courses', 'batches', 'enrollments', 'registration_requests'];

    public function up(): void
    {
        Schema::create('schools', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->timestamps();
        });
        foreach (config('demo.schools') as $name) {
            DB::table('schools')->insert(['name' => $name, 'created_at' => now(), 'updated_at' => now()]);
        }
        $first = DB::table('schools')->min('id');

        foreach ($this->tables as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->unsignedBigInteger('school_id')->nullable()->index());
            DB::table($table)->update(['school_id' => $first]);
        }
        Schema::table('students', fn (Blueprint $t) => $t->unsignedBigInteger('user_id')->nullable()->index());

        Schema::create('vouchers', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('school_id')->index();
            $t->unsignedBigInteger('student_id')->index();
            $t->string('month', 7);
            $t->unsignedInteger('amount');
            $t->date('due_date');
            $t->unsignedInteger('late_fine')->default(0);
            $t->string('status')->default('unpaid');
            $t->timestamps();
            $t->unique(['student_id', 'month']);
        });

        Schema::create('voucher_templates', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('school_id')->nullable()->unique();
            foreach (['color', 'font', 'size', 'layout', 'language'] as $column) {
                $t->string($column);
            }
            $t->text('bank_details')->nullable();
            $t->string('footer')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voucher_templates');
        Schema::dropIfExists('vouchers');
        Schema::table('students', fn (Blueprint $t) => $t->dropColumn('user_id'));
        foreach ($this->tables as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropColumn('school_id'));
        }
        Schema::dropIfExists('schools');
    }
};
