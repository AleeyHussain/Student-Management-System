<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-[#173f3a] text-white">
    <header class="mx-auto flex w-full max-w-5xl items-center justify-between p-6">
        <span class="text-lg font-bold">Student Management</span>
        @if(Route::has('login'))
            <nav class="flex gap-2 text-sm">
                @auth
                    <a href="{{ url('/dashboard') }}" class="rounded-full border border-white/40 px-4 py-2">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-full border border-white/40 px-4 py-2">Log in</a>
                    @if(Route::has('register'))
                        <a href="{{ route('register') }}" class="rounded-full bg-[#ffcc4d] px-4 py-2 font-semibold text-[#173f3a]">Register</a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <main class="mx-auto flex w-full max-w-5xl grow flex-col justify-center p-6">
        <h1 class="max-w-2xl text-4xl font-bold leading-tight md:text-5xl">Run your institute from one place</h1>
        <p class="mt-4 max-w-xl text-white/75">Manage students, teachers, courses, batches and enrolments without juggling spreadsheets.</p>
        <a href="{{ auth()->check() ? url('/dashboard') : url('/login') }}" class="mt-8 self-start rounded-full bg-[#ffcc4d] px-7 py-3 font-semibold text-[#173f3a]">Get started</a>

        <div class="mt-14 grid gap-4 md:grid-cols-3">
            @foreach([
                'Students' => 'Admissions, profiles and enrolment records.',
                'Teachers' => 'A faculty directory with course assignments.',
                'Courses and batches' => 'Course details, durations and batch schedules.',
            ] as $title => $text)
                <div class="rounded-2xl border-t-4 border-[#ffcc4d] bg-white p-5 text-[#173f3a]">
                    <h2 class="font-semibold">{{ $title }}</h2>
                    <p class="mt-1 text-sm text-gray-600">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </main>
</body>
</html>
