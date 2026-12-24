<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        :root {
            --board: #173f3a;   /* chalkboard green */
            --chalk: #f3f7f5;
            --pencil: #ffcc4d;  /* pencil yellow */
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
            color: #333;
        }

        .app-nav {
            background: var(--board);
            border-bottom: 3px solid var(--pencil);
            box-shadow: 0 6px 20px rgba(23, 63, 58, .18);
            margin-bottom: 28px;
            padding: 10px 0;
        }

        .app-nav .navbar-brand {
            display: flex;
            align-items: center;
            color: #fff;
            font-weight: 700;
            font-size: 1.05rem;
        }

        .brand-mark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            margin-right: 10px;
            border-radius: 10px;
            background: var(--pencil);
            color: var(--board);
        }

        .app-nav .nav-link {
            display: flex;
            align-items: center;
            margin: 2px;
            padding: 8px 12px;
            border-radius: 999px;
            color: rgba(243, 247, 245, .8);
            font-size: .9rem;
            font-weight: 500;
            white-space: nowrap;
            transition: background-color .2s, color .2s;
        }

        .app-nav .nav-link .fa { margin-right: 7px; }

        .app-nav .navbar-nav .nav-link:hover {
            background: rgba(255, 255, 255, .1);
            color: #fff;
        }

        .app-nav .navbar-nav .nav-link.active {
            background: var(--chalk);
            color: var(--board);
            font-weight: 600;
        }

        .user-area {
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }

        .avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            margin-right: 10px;
            border: 2px solid var(--pencil);
            border-radius: 50%;
            color: #fff;
            font-weight: 700;
        }

        .user-meta {
            margin-right: 14px;
            color: #fff;
            font-size: .85rem;
            line-height: 1.25;
        }

        .user-meta small {
            display: block;
            color: rgba(243, 247, 245, .7);
        }

        .btn-nav {
            border-radius: 999px;
            padding: 6px 14px;
            border: 1px solid rgba(255, 255, 255, .35);
            color: #fff;
        }

        .btn-nav:hover {
            background: #fff;
            color: var(--board);
        }

        .btn-nav-primary,
        .btn-nav-primary:hover {
            background: var(--pencil);
            border-color: var(--pencil);
            color: var(--board);
            font-weight: 600;
        }

        .app-nav a:focus-visible,
        .app-nav button:focus-visible {
            outline: 2px solid var(--pencil);
            outline-offset: 2px;
        }

        /* Collapsed menu (below Bootstrap's xl breakpoint) */
        @media (max-width: 1199.98px) {
            .app-nav .navbar-collapse { padding-top: 12px; }
            .app-nav .nav-link { border-radius: 10px; }
            .user-area {
                margin-top: 10px;
                padding-top: 12px;
                border-top: 1px solid rgba(255, 255, 255, .15);
            }
            .user-meta { margin-right: auto; }
        }

        /* Top loader bar */
        #top-loader {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 0%;
            background: var(--pencil);
            z-index: 9999;
            transition: width 0.25s ease, opacity 0.25s ease;
        }

        /* Centered spinner overlay */
        #page-spinner {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.65);
            z-index: 9998;
            align-items: center;
            justify-content: center;
        }

        #page-spinner.show {
            display: flex;
        }
    </style>
</head>
<body>
    <div id="top-loader"></div>
    <div id="page-spinner" aria-hidden="true">
        <div class="spinner-border text-success" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>

    @php
        $role = optional(Auth::user())->role;

        // [label, path, icon, visible?]
        $links = [
            ['Home',        'dashboard',             'home',     true],
            ['Schools',     'schools',               'building', $role === 'super_admin'],
            ['Requests',    'registration-requests', 'envelope', $role === 'admin'],
            ['Courses',     'courses',               'book',     in_array($role, ['admin', 'teacher'])],
            ['Batches',     'batches',               'calendar', $role === 'admin'],
            ['Students',    'students',              'users',    in_array($role, ['admin', 'teacher'])],
            ['Enrolment',   'enrollments',           'pencil-square-o', in_array($role, ['admin', 'teacher'])],
            ['Vouchers',    'vouchers',              'money',    in_array($role, ['admin', 'teacher'])],
            ['Voucher design', 'voucher-design',     'paint-brush', in_array($role, ['admin', 'super_admin'])],
            ['Teachers',    'teachers',              'user',     $role === 'admin'],
            ['My vouchers', 'my-vouchers',           'money',    $role === 'student'],
        ];
    @endphp

    <nav class="navbar navbar-expand-xl navbar-dark sticky-top app-nav">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/dashboard') }}">
                <span class="brand-mark"><i class="fa fa-graduation-cap" aria-hidden="true"></i></span>
                Student Management
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#rbacNavbar" aria-controls="rbacNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="rbacNavbar">
                <ul class="navbar-nav mr-auto ml-xl-3">
                    @foreach($links as [$label, $path, $icon, $visible])
                        @if($visible)
                            @php $active = Request::is($path, $path.'/*'); @endphp
                            <li class="nav-item">
                                <a class="nav-link {{ $active ? 'active' : '' }}" href="{{ url($path) }}" @if($active) aria-current="page" @endif>
                                    <i class="fa fa-{{ $icon }}" aria-hidden="true"></i>{{ $label }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>

                <div class="user-area">
                    @auth
                        <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                        <span class="user-meta">
                            {{ \Illuminate\Support\Str::limit(Auth::user()->name, 16) }}
                            <small>{{ ucfirst($role) }}</small>
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="mb-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-nav">
                                <i class="fa fa-sign-out" aria-hidden="true"></i> Logout
                            </button>
                        </form>
                    @else
                        <a class="btn btn-sm btn-nav mr-2" href="{{ route('login') }}">Login</a>
                        <a class="btn btn-sm btn-nav btn-nav-primary" href="{{ route('register') }}">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        @include('partials.page-guide')
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const bar = document.getElementById('top-loader');
            const spinner = document.getElementById('page-spinner');

            function showLoader() {
                if (bar) {
                    bar.style.opacity = '1';
                    bar.style.width = '75%';
                }
                if (spinner) {
                    spinner.classList.add('show');
                }
            }

            function hideLoader() {
                if (bar) {
                    bar.style.width = '100%';
                    setTimeout(() => {
                        bar.style.opacity = '0';
                        bar.style.width = '0%';
                    }, 250);
                }
                if (spinner) {
                    spinner.classList.remove('show');
                }
            }

            document.addEventListener('click', (e) => {
                const link = e.target.closest('a[href]');
                if (!link || e.defaultPrevented) return;
                const href = link.getAttribute('href');
                if (/^(#|mailto:|tel:|javascript:)/.test(href) || link.target === '_blank' ||
                    link.hasAttribute('download') || e.ctrlKey || e.metaKey || e.shiftKey) return;
                showLoader();
            });

            // Skip cancelled submits, e.g. when the user presses "Cancel" on a confirm()
            document.addEventListener('submit', (e) => {
                if (!e.defaultPrevented) showLoader();
            });
            window.addEventListener('pageshow', hideLoader);
        })();
    </script>
</body>
</html>
