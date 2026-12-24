<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Creates the super admin from environment variables, never from the code
Artisan::command('app:super-admin', function () {
    $email = env('SUPER_ADMIN_EMAIL');
    $password = env('SUPER_ADMIN_PASSWORD');
    if ($email && $password) {
        \App\Models\User::firstOrNew(['email' => $email])
            ->forceFill(['name' => 'Super Admin', 'password' => $password, 'role' => 'super_admin', 'school_id' => null])
            ->save();
    }
    // Lock the old public demo password
    $old = \App\Models\User::where('email', 'admin@admin.com')->first();
    if ($old && \Illuminate\Support\Facades\Hash::check('password123', $old->password)) {
        $old->forceFill(['password' => \Illuminate\Support\Str::random(40)])->save();
    }
});
