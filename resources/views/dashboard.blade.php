@php
    $user = auth()->user();
    $isAdmin = $user?->role === 'admin';

    if ($isAdmin) {
        $stats = [
            'Students' => [\App\Models\Student::count(), 'students'],
            'Teachers' => [\App\Models\Teacher::count(), 'teachers'],
            'Courses'  => [\App\Models\Course::count(), 'courses'],
            'Batches'  => [\App\Models\Batch::count(), 'batches'],
        ];
        $recent = \App\Models\Enrollment::with('student', 'batch.course')->latest()->take(5)->get();
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — Student Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f7f6] text-[#212529]">
    <nav class="border-b-4 border-[#ffcc4d] bg-[#173f3a] text-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-6 py-3">
            <a href="{{ url('/') }}" class="text-lg font-bold">Student Management</a>
            <div class="flex flex-wrap items-center gap-2 text-sm">
                @if($isAdmin)
                    @foreach(['registration-requests', 'courses', 'batches', 'students', 'enrollments', 'vouchers', 'voucher-design', 'teachers'] as $path)
                        <a href="{{ url($path) }}" class="rounded-full px-3 py-1.5 hover:bg-white/10">{{ ucfirst(str_replace('-', ' ', $path)) }}</a>
                    @endforeach
                @endif
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="cursor-pointer rounded-full border border-white/40 px-4 py-1.5 hover:bg-white hover:text-[#173f3a]">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-6xl space-y-5 p-6">
        @include('partials.page-guide')
        <section class="rounded-2xl bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-bold">Welcome back{{ $user ? ', '.$user->name : '' }}</h1>
            <p class="mt-1 text-sm text-gray-500">{{ now()->format('l, j F Y') }}</p>
            @if($isAdmin)
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach(['students' => 'Add student', 'teachers' => 'Add teacher', 'courses' => 'Add course', 'batches' => 'Create batch'] as $path => $label)
                        <a href="{{ url($path.'/create') }}" class="rounded-full bg-[#ffcc4d] px-4 py-2 text-sm font-semibold text-[#173f3a] hover:bg-[#f5bd2e]">{{ $label }}</a>
                    @endforeach
                </div>
            @endif
        </section>

        @if($isAdmin)
            <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                @foreach($stats as $label => [$count, $path])
                    <a href="{{ url($path) }}" class="rounded-2xl border-l-4 border-[#ffcc4d] bg-white p-5 shadow-sm hover:bg-amber-50">
                        <p class="text-3xl font-bold text-[#173f3a]">{{ $count }}</p>
                        <p class="text-sm text-gray-500">{{ $label }}</p>
                    </a>
                @endforeach
            </section>

            <section class="overflow-x-auto rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="mb-3 text-lg font-semibold">Recent enrolments</h2>
                <table class="w-full text-left text-sm">
                    <thead class="text-gray-500">
                        <tr><th class="py-2">Student</th><th>Course</th><th>Batch</th><th>Added</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recent as $enrollment)
                            <tr class="border-t border-gray-100">
                                <td class="py-2">{{ $enrollment->student?->name }}</td>
                                <td>{{ $enrollment->batch?->course?->name }}</td>
                                <td>{{ $enrollment->batch?->name }}</td>
                                <td>{{ $enrollment->created_at?->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-4 text-gray-500">No enrolments yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        @endif
    </main>
    @include('partials.loader')
</body>
</html>
