<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.png') }}">

    <title>
        @yield('title', 'College Management System')
    </title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body>


    <!-- ================= SIDEBAR ================= -->

    <div class="sidebar">

        <div class="logo">

            <h2>College MS</h2>

            <p>Management System</p>

        </div>


        <div class="menu">

            <a href="{{ route('dashboard') }}"
                class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('students.index') }}"
                class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                Students
            </a>
            <a href="{{ route('courses.index') }}"
                class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                Courses
            </a>

            <!-- <a href="#">
            Teachers
        </a>

        <a href="#">
            Departments
        </a> -->

           <a href="{{route('attendance.index')}}"
                class="{{request()->routeIs('attendance.*') ? 'active' : ''}}">
                Attendance
            </a>    
            
            
            <a href="{{ route('fees.index') }}"
                class="{{ request()->routeIs('fees.*') ? 'active' : '' }}">
                Fees
            </a>
             

            <a href="#">
            Reports
        </a>

    </div> 


            <!-- LOGOUT -->

            <div class="logout">

                <form action="{{ route('logout') }}" method="POST">

                    @csrf

                    <button type="submit">
                        Logout
                    </button>

                </form>

            </div>

        </div>


        <!-- ================= MAIN ================= -->

        <div class="main">


            <!-- TOPBAR -->

            <div class="topbar">

                <h2>
                    @yield('page-title', 'Dashboard')
                </h2>

                <div class="user">

                    Welcome,
                    <strong>{{ Auth::user()->name }}</strong>

                </div>

            </div>


            <!-- PAGE CONTENT -->

            <div class="content">

                @yield('content')

            </div>


        </div>


</body>

</html>