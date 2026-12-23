<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Dashboard') }} — Institutional Student Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f6f8] text-[#212529]">
    <div class="mx-auto max-w-6xl space-y-4 p-6">
        {{-- Top Navigation Bar --}}
        <div class="flex flex-wrap items-center justify-between gap-3 rounded border border-[#dee2e6] bg-white px-5 py-3 shadow-sm">
            <div class="flex items-center gap-3">
                <a href="{{ url('/dashboard') }}"
                   class="inline-flex items-center rounded bg-[#2c3b46] px-4 py-2 text-sm font-semibold text-white hover:bg-[#1f2a32]">
                    &larr; Dashboard
                </a>
                <span class="text-sm font-medium text-[#495057]">Client Demo Overview</span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ url('/courses') }}" class="rounded bg-[#28a745] px-4 py-2 text-sm font-medium text-white hover:bg-[#218838]">
                    + Manage Courses
                </a>
                <a href="{{ url('/teachers') }}" class="rounded border border-[#ced4da] bg-white px-4 py-2 text-sm font-medium text-[#343a40] hover:bg-[#f8f9fa]">
                    Teachers
                </a>
                <a href="{{ url('/batches') }}" class="rounded border border-[#ced4da] bg-white px-4 py-2 text-sm font-medium text-[#343a40] hover:bg-[#f8f9fa]">
                    Batches
                </a>
            </div>
        </div>

        {{-- Hero Card --}}
        <div class="rounded border border-[#dee2e6] bg-white p-5 shadow-sm">
            <span class="inline-block rounded bg-[#e9ecef] px-2.5 py-0.5 text-xs font-semibold text-[#495057]">
                Client Demo
            </span>
            <h1 class="mt-2 text-2xl font-semibold text-[#212529]">
                Institutional Student Management System
            </h1>
            <p class="mt-1 text-sm text-[#6c757d]">
                Built for your ease—manage students, faculty, courses, and batches from one clean admin workspace.
            </p>
        </div>

        {{-- Metric Cards --}}
        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded border border-[#dee2e6] border-l-4 border-l-[#2c3b46] bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-[#6c757d]">Institutes Using</p>
                <p class="mt-2 text-3xl font-bold text-[#212529]">7</p>
                <p class="mt-1 text-xs text-[#6c757d]">Active institutional rollouts</p>
            </div>
            <div class="rounded border border-[#dee2e6] border-l-4 border-l-[#28a745] bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-[#6c757d]">Students Managed</p>
                <p class="mt-2 text-3xl font-bold text-[#212529]">3,500+</p>
                <p class="mt-1 text-xs text-[#6c757d]">Enrollment, profiles &amp; records</p>
            </div>
            <div class="rounded border border-[#dee2e6] border-l-4 border-l-[#495057] bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-[#6c757d]">Teachers Managed</p>
                <p class="mt-2 text-3xl font-bold text-[#212529]">70+</p>
                <p class="mt-1 text-xs text-[#6c757d]">Faculty directory &amp; assignments</p>
            </div>
        </div>

        {{-- Demo Overview Panel --}}
        <div class="rounded border border-[#dee2e6] bg-white p-5 shadow-sm">
            <h2 class="border-b border-[#e9ecef] pb-3 text-lg font-semibold text-[#212529]">
                Demo Overview &amp; Modules
            </h2>
            <div class="mt-4 grid gap-3 text-sm text-[#495057] md:grid-cols-2">
                <div>&bull; Student admissions, lists &amp; enrollment tracking</div>
                <div>&bull; Faculty &amp; teacher directory management</div>
                <div>&bull; Course syllabi, durations &amp; batch scheduling</div>
                <div>&bull; Ready for custom branding &amp; institutional hosting</div>
            </div>
            <p class="mt-5 border-t border-[#e9ecef] pt-3 text-xs text-[#6c757d]">
                Client evaluation build on
                <a href="https://student-management-system-1-fzi2.onrender.com" class="underline hover:text-[#212529]">Render</a>
                —sample sandbox figures shown for demonstration.
            </p>
        </div>
    </div>
</body>
</html>
