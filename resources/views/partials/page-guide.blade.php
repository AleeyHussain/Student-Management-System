@php
    // page => [heading, what must exist first, links to those pages]
    $guides = [
        'login' => ['Log in', 'You need an account approved by your school admin.', ['register' => 'Register']],
        'register' => ['Register', 'Your school must be in the list. The admin approves your request before you can log in.', []],
        'dashboard' => ['Dashboard', 'Set up in this order: courses, batches, students, enrolments, vouchers.', ['courses' => 'Start with courses']],
        'schools' => ['Schools', 'Step 1. Add each school and its admin before anything else.', []],
        'registration-requests' => ['Registration requests', 'People appear here after they register for your school.', []],
        'courses' => ['Courses', 'Step 1. Nothing is needed first. Batches and course fees depend on courses.', []],
        'batches' => ['Batches', 'Step 2. Create a course first.', ['courses' => 'Courses']],
        'students' => ['Students', 'Step 3. Add students here, or approve their registration.', ['registration-requests' => 'Requests']],
        'enrollments' => ['Enrolments', 'Step 4. You need a batch and a student first.', ['batches' => 'Batches', 'students' => 'Students']],
        'vouchers' => ['Vouchers', 'Step 5. You need students. Add courses and fees if vouchers should show them.', ['students' => 'Students', 'courses' => 'Courses']],
        'voucher-design' => ['Voucher design', 'Optional. Set this before students download vouchers.', ['vouchers' => 'Vouchers']],
        'teachers' => ['Teachers', 'Nothing is needed first. Teacher records are not linked to batches yet.', []],
        'my-vouchers' => ['My vouchers', 'Your registration must be approved. To pick a course, the school must set its fee.', []],
        'demo' => ['Guest demo', 'No account needed. Everything here is sample data.', []],
    ];
    $guide = $guides[Request::segment(1)] ?? null;
    $isAdmin = auth()->user()?->role === 'admin';
@endphp
@if($guide)
    <div style="background:#fff;border-left:5px solid #ffcc4d;border-radius:10px;padding:12px 16px;margin-bottom:18px;box-shadow:0 2px 8px rgba(23,63,58,.07)">
        <div style="font-weight:700;color:#173f3a">{{ $guide[0] }}</div>
        <div style="font-size:.9rem;color:#4b5563">{{ $guide[1] }}
            @foreach($guide[2] as $path => $label)
                @if($isAdmin || $path === 'register')
                    <a href="{{ url($path) }}" style="color:#173f3a;text-decoration:underline;margin-left:8px">{{ $label }}</a>
                @endif
            @endforeach
        </div>
    </div>
@endif
