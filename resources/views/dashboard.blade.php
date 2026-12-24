@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')


@section('content')

<div class="page-title">

    <h1>College Dashboard</h1>

    <p>Manage your college activities from one place.</p>

</div>


<div class="cards">


    <div class="card">

        <div class="card-title">
            Total Students
        </div>

        <h2>{{ $totalStudents }}</h2>

        <p>Active students</p>

    </div>


    <div class="card">

        <div class="card-title">
            Total Courses
        </div>

        <h2>{{ $totalCourses }}</h2>

        <p>Available courses</p>

    </div>


    <div class="card">

        <div class="card-title">
            Total Attendance
        </div>

        <h2>{{ $totalPresent }}</h2>
        <p>Total Attendance</p>

    </div>


    <div class="card">

        <div class="card-title">
            Pending Fees
        </div>

        <h2>₹{{ number_format($pendingFees, 2) }}</h2>
        <p>Pending Fees</p>
        <p>Need to collect</p>

    </div>

</div>


<div class="section">

    <h2>Recent Students</h2>

    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Student Name</th>
                    <th>Course</th>
                    <th>Email</th>
                    <th>Status</th>

                </tr>

            </thead>


            <tbody>

                <tr>

                    <td>1</td>
                    <td>Krisha Gajjar</td>
                    <td>BCA</td>
                    <td>krisha@gmail.com</td>

                    <td>
                        <span class="status">
                            Active
                        </span>
                    </td>

                </tr>


                <tr>

                    <td>2</td>
                    <td>Zeel Patel</td>
                    <td>BCA</td>
                    <td>zeel@gmail.com</td>

                    <td>
                        <span class="status">
                            Active
                        </span>
                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</div>

@endsection