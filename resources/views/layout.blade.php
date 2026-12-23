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
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
            color: #333;
        }

        .navbar {
            background-color: #ffffff !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 24px;
            padding: 12px 0;
        }

        .nav-link.active-link {
            background-color: #2c3e50;
            color: #ffffff !important;
            border-radius: 6px;
            font-weight: 600;
        }

        .logout-btn {
            color: #e74c3c;
            border-color: #e74c3c;
        }

        .logout-btn:hover {
            background-color: #e74c3c;
            color: #ffffff;
        }

        /* Top loader bar */
        #top-loader {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 0%;
            background: #04AA6D;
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

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand font-weight-bold" href="{{ url('/dashboard') }}">
                Student Management System
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#rbacNavbar" aria-controls="rbacNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="rbacNavbar">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('dashboard') ? 'active-link' : '' }}" href="{{ url('/dashboard') }}">Home</a>
                    </li>

                    @auth
                        @if(Auth::user()->role == 'admin')
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('teachers*') ? 'active-link' : '' }}" href="{{ url('/teachers') }}">Teacher</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('batches*') ? 'active-link' : '' }}" href="{{ url('/batches') }}">Batches</a>
                            </li>
                        @endif

                        @if(Auth::user()->role == 'admin' || Auth::user()->role == 'teacher')
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('courses*') ? 'active-link' : '' }}" href="{{ url('/courses') }}">Courses</a>
                            </li>
                        @endif

                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('students*') ? 'active-link' : '' }}" href="{{ url('/students') }}">Student List</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('enrollments*') ? 'active-link' : '' }}" href="{{ url('/enrollments') }}">Enrolment</a>
                        </li>
                    @endauth
                </ul>

                <div class="d-flex align-items-center">
                    @auth
                        <span class="navbar-text mr-3">
                            Logged in as: <strong>{{ ucfirst(Auth::user()->role) }}</strong>
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="mb-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger logout-btn">
                                <i class="fa fa-sign-out"></i> Logout
                            </button>
                        </form>
                    @else
                        <a class="btn btn-sm btn-outline-secondary mr-2" href="{{ route('login') }}">Login</a>
                        <a class="btn btn-sm btn-success" href="{{ route('register') }}">Register</a>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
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
                if (!link) return;
                const href = link.getAttribute('href');
                if (!href || href.startsWith('#') || link.target === '_blank' || e.ctrlKey || e.metaKey) return;
                showLoader();
            });

            document.addEventListener('submit', () => showLoader());
            window.addEventListener('pageshow', hideLoader);
        })();
    </script>
</body>
</html>
