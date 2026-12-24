<?php

namespace App\Http\Controllers;

use App\Exports\AttendanceExport;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class AttendanceController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | SHOW ATTENDANCE
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
      
        if ($request->ajax()) {

            $attendance = Attendance::with('student')
                ->select('attendance.*');

            return DataTables::eloquent($attendance)

                /* STUDENT NAME*/

                ->addColumn('student_name', function ($record) {

                    if ($record->student) {

                        return '<strong>'
                            . e(
                                $record->student->first_name
                                . ' '
                                . ($record->student->last_name ?? '')
                            )
                            . '</strong>';

                    }

                    return '<span style="color:#999;">
                                Student Deleted
                            </span>';
                })


                /*ATTENDANCE DATE */

                ->editColumn('attendance_date', function ($record) {

                    return \Carbon\Carbon::parse(
                        $record->attendance_date
                    )->format('d M Y');

                })


                /* STATUS */

                ->editColumn('status', function ($record) {

                    if ($record->status === 'Present') {

                        return '<span class="attendance-present">
                                    Present
                                </span>';

                    }

                    return '<span class="attendance-absent">
                                Absent
                            </span>';
                })


                /*ACTION BUTTONS */

                ->addColumn('action', function ($record) {

                    $studentName =
                        $record->student
                            ? $record->student->first_name
                            : 'this attendance record';


                    return '

                        <div class="action-buttons">

                            <!-- EDIT -->

                            <button
                                type="button"
                                class="btn btn-edit edit-attendance-btn"

                                data-id="' . $record->id . '"

                                data-update-url="' .
                                    route(
                                        'attendance.update',
                                        $record->id
                                    ) . '"

                                data-student-id="' .
                                    $record->student_id . '"

                                data-date="' .
                                    $record->attendance_date . '"

                                data-status="' .
                                    e($record->status) . '"
                            >
                                Edit
                            </button>


                            <!-- DELETE -->

                            <button
                                type="button"
                                class="btn btn-danger delete-attendance-btn"

                                data-url="' .
                                    route(
                                        'attendance.destroy',
                                        $record->id
                                    ) . '"

                                data-name="' .
                                    e($studentName) . '"
                            >
                                Delete
                            </button>

                        </div>

                    ';
                })


                /*
                |--------------------------------------------------------------------------
                | RAW HTML
                |--------------------------------------------------------------------------
                */

                ->rawColumns([
                    'student_name',
                    'status',
                    'action'
                ])

                ->make(true);
        }


        /*
        |--------------------------------------------------------------------------
        | NORMAL PAGE LOAD
        |--------------------------------------------------------------------------
        */

        $students = Student::orderBy(
            'first_name',
            'asc'
        )->get();


        return view(
            'attendance.index',
            compact('students')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | STORE ATTENDANCE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([

            'student_ids' =>
                'required|array',

            'student_ids.*' =>
                'exists:students,id',

            'attendance_date' =>
                'required|date',

            'status' =>
                'required|in:Present,Absent',

        ]);


        foreach ($request->student_ids as $studentId) {

            /*
            |--------------------------------------------------------------------------
            | CHECK DUPLICATE
            |--------------------------------------------------------------------------
            */

            $exists = Attendance::where(
                'student_id',
                $studentId
            )
            ->where(
                'attendance_date',
                $request->attendance_date
            )
            ->exists();


            /*
            |--------------------------------------------------------------------------
            | CREATE ONLY IF NOT EXISTS
            |--------------------------------------------------------------------------
            */

            if (!$exists) {

                Attendance::create([

                    'student_id' =>
                        $studentId,

                    'attendance_date' =>
                        $request->attendance_date,

                    'status' =>
                        $request->status,

                ]);
            }
        }


        /*
        |--------------------------------------------------------------------------
        | AJAX RESPONSE
        |--------------------------------------------------------------------------
        */

        if ($request->ajax()) {

            return response()->json([

                'success' => true,

                'message' =>
                    'Attendance saved successfully.'

            ]);
        }


        return redirect()
            ->route('attendance.index')
            ->with(
                'success',
                'Attendance saved successfully.'
            );
    }

        public function show(Attendance $attendance)
    {
        // Example: return a view or JSON response
        return view('attendance.show', compact('attendance'));
    }
    /*
    |--------------------------------------------------------------------------
    | UPDATE ATTENDANCE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Attendance $attendance
    ) {

        $request->validate([

            'student_id' =>
                'required|exists:students,id',

            'attendance_date' =>
                'required|date',

            'status' =>
                'required|in:Present,Absent',

        ]);


        $attendance->update([

            'student_id' =>
                $request->student_id,

            'attendance_date' =>
                $request->attendance_date,

            'status' =>
                $request->status,

        ]);


        /*
        |--------------------------------------------------------------------------
        | AJAX RESPONSE
        |--------------------------------------------------------------------------
        */

        if ($request->ajax()) {

            return response()->json([

                'success' => true,

                'message' =>
                    'Attendance updated successfully.'

            ]);
        }


        return redirect()
            ->route('attendance.index')
            ->with(
                'success',
                'Attendance updated successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DELETE ATTENDANCE
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Request $request,
        Attendance $attendance
    ) {

        $attendance->delete();


        /*
        |--------------------------------------------------------------------------
        | AJAX RESPONSE
        |--------------------------------------------------------------------------
        */

        if ($request->ajax()) {

            return response()->json([

                'success' => true,

                'message' =>
                    'Attendance deleted successfully.'

            ]);
        }


        return redirect()
            ->route('attendance.index')
            ->with(
                'success',
                'Attendance deleted successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EXPORT ATTENDANCE
    |--------------------------------------------------------------------------
    */

    public function export()
    {
        return Excel::download(
            new AttendanceExport,
            'attendance.xlsx'
        );
    }
}