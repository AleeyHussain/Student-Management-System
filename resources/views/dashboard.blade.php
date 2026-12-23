<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        {{-- Demo Hero Banner --}}
        <div class="rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900/70">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <span class="inline-flex items-center rounded-md bg-emerald-500/10 px-2.5 py-0.5 text-xs font-medium text-emerald-600 ring-1 ring-inset ring-emerald-500/20 dark:text-emerald-400">
                        Sample Demo Data
                    </span>
                    <h1 class="mt-2 text-2xl font-semibold text-neutral-900 dark:text-white">
                        Institutional Student Management System
                    </h1>
                    <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">
                        Built for your ease—manage students, faculty, batches, and academic workflows in one place.
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ url('/teachers') }}" class="rounded-lg bg-neutral-900 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-800 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">
                        Explore Teachers
                    </a>
                    <a href="{{ url('/batches') }}" class="rounded-lg border border-neutral-300 px-4 py-2 text-sm font-medium text-neutral-700 hover:bg-neutral-100 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800">
                        View Batches
                    </a>
                </div>
            </div>
        </div>

        {{-- Top 3 Metric Cards (Sample Demo Benchmarks) --}}
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-neutral-900/50">
                <p class="text-xs uppercase tracking-wider text-neutral-500 dark:text-neutral-400">Students (Sample)</p>
                <p class="mt-2 text-3xl font-semibold text-neutral-900 dark:text-white">{{ ($studentCount ?? 0) > 0 ? $studentCount : '1,240' }}</p>
                <p class="mt-1 text-xs text-neutral-500">Demo capacity across active cohorts</p>
            </div>
            <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-neutral-900/50">
                <p class="text-xs uppercase tracking-wider text-neutral-500 dark:text-neutral-400">Faculty Members (Sample)</p>
                <p class="mt-2 text-3xl font-semibold text-neutral-900 dark:text-white">{{ ($teacherCount ?? 0) > 0 ? $teacherCount : '68' }}</p>
                <p class="mt-1 text-xs text-neutral-500">Sample department directory</p>
            </div>
            <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-neutral-900/50">
                <p class="text-xs uppercase tracking-wider text-neutral-500 dark:text-neutral-400">Active Batches (Sample)</p>
                <p class="mt-2 text-3xl font-semibold text-neutral-900 dark:text-white">{{ ($batchCount ?? 0) > 0 ? $batchCount : '24' }}</p>
                <p class="mt-1 text-xs text-neutral-500">Sample schedules &amp; term tracking</p>
            </div>
        </div>

        {{-- Bottom Sandbox Overview --}}
        <div class="relative flex-1 overflow-hidden rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900/50">
            <h2 class="text-base font-semibold text-neutral-900 dark:text-white">What Clients Can Test in This Sandbox</h2>
            <ul class="mt-3 grid gap-2 text-sm text-neutral-600 dark:text-neutral-300 sm:grid-cols-2">
                <li>• Role-based admin navigation &amp; clean UI</li>
                <li>• Faculty &amp; teacher directory management</li>
                <li>• Batch &amp; academic group organization</li>
                <li>• Ready for custom ERP, LMS &amp; attendance modules</li>
            </ul>
            <p class="mt-5 border-t border-neutral-200 pt-4 text-xs text-neutral-500 dark:border-neutral-800">
                Interactive demo environment on Render—figures shown are sample sandbox metrics; live data resets on restarts.
            </p>
        </div>
    </div>
</x-layouts::app>
