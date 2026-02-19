<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    
    <!-- CSS Links -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com" rel="stylesheet">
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
            margin-bottom: 30px;
            padding: 15px 0;
        }

        .sidebar {
            background-color: #2c3e50;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 10px 0;
            min-height: 400px;
        }

        .sidebar a, .sidebar button {
            display: block;
            width: 100%;
            text-align: left;
            color: #bdc3c7;
            padding: 14px 20px;
            text-decoration: none;
            font-weight: 400;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            background: none;
            border-top: none;
            border-right: none;
            border-bottom: none;
            cursor: pointer;
        }

        .sidebar a.active {
            background-color: #34495e;
            color: #ffffff !important;
            border-left: 4px solid #04AA6D;
            font-weight: 600;
        }

        .sidebar a:hover:not(.active), .sidebar button:hover {
            background-color: #3e5871;
            color: #ffffff;
            padding-left: 25px;
            text-decoration: none;
        }

        .logout-btn { color: #e74c3c !important; }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="#"><h2>Student Management System</h2></a>
            @auth
                <span class="navbar-text">
                    Logged in as: <strong>{{ ucfirst(Auth::user()->role) }}</strong>
                </span>
            @endauth
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="sidebar">
                    <!-- Home is visible to everyone -->
                    <a class="{{ Request::is('dashboard') ? 'active' : '' }}" href="{{ url('/dashboard') }}">Home</a>

                    @auth
                        <!-- 1. ADMIN ONLY LINKS -->
                        @if(Auth::user()->role == 'admin')
                            <a class="{{ Request::is('teachers*') ? 'active' : '' }}" href="{{ url('/teachers') }}">Teacher</a>
                            <a class="{{ Request::is('courses*') ? 'active' : '' }}" href="{{ url('/courses') }}">Courses</a>
                            <a class="{{ Request::is('batches*') ? 'active' : '' }}" href="{{ url('/batches') }}">Batches</a>
                        @endif

                        <!-- 2. ACCESSIBLE TO ADMIN AND TEACHER -->
                        @if(Auth::user()->role == 'admin' || Auth::user()->role == 'teacher')
                            <a class="{{ Request::is('courses*') ? 'active' : '' }}" href="{{ url('/courses') }}">Courses</a>
                        @endif

                        <!-- 3. ACCESSIBLE TO EVERYONE (including Students) -->
                        <a class="{{ Request::is('students*') ? 'active' : '' }}" href="{{ url('/students') }}">Student List</a>
                        <a class="{{ Request::is('enrollments*') ? 'active' : '' }}" href="{{ url('/enrollments') }}">Enrolment</a>

                        <!-- LOGOUT SECTION -->
                        <hr style="border-color: #3e5871;">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="logout-btn">
                                <i class="fa fa-sign-out"></i> Logout
                            </button>
                        </form>
                    @endauth

                    @guest
                        <a href="{{ route('login') }}">Login</a>
                        <a href="{{ route('register') }}">Register</a>
                    @endguest
                </div>
            </div>

            <div class="col-md-9">
                @yield('content')
            </div>
        </div>
    </div>

</body>
</html>
