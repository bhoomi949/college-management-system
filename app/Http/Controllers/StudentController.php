<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
  
    public function index(Request $request)
    {
   
        if ($request->ajax()) {

            $students = Student::with('course')
                ->select('students.*');


            /*
            |--------------------------------------------------------------------------
            | Yajra DataTable
            |--------------------------------------------------------------------------
            */

            return DataTables::eloquent($students)


                ->addColumn('student_name', function ($student) {

                    return trim(
                        $student->first_name . ' ' .
                        ($student->last_name ?? '')
                    );

                })

                ->addColumn('photo', function ($student) {

                    if ($student->photo) {

                        return '<img src="' . asset('storage/' . $student->photo) . '"
                                    width="45"
                                    height="45"
                                    style="border-radius:50%; object-fit:cover;">';

                    }

                    return '<span>No Photo</span>';

                })

                ->addColumn('course_name', function ($student) {

                    if ($student->course) {

                        return '<strong>'
                            . e($student->course->course_code)
                            . '</strong> - '
                            . e($student->course->course_name);

                    }

                    return '<span style="color:#999;">
                                No Course
                            </span>';

                })

                ->editColumn('phone', function ($student) {

                    return $student->phone ?? '-';

                })



                ->editColumn('semester', function ($student) {

                    return $student->semester ?? '-';

                })


                ->editColumn('admission_date', function ($student) {

                    return $student->admission_date ?? '-';

                })


                ->addColumn('action', function ($student) {

                    return '

                    <div class="action-buttons">

                        <button
                            type="button"
                            class="btn btn-edit edit-btn"

                            data-id="' . $student->id . '"

                            data-student-code="' .
                                e($student->student_code) . '"

                            data-first-name="' .
                                e($student->first_name) . '"

                            data-last-name="' .
                                e($student->last_name ?? '') . '"

                            data-email="' .
                                e($student->email) . '"

                            data-photo="' .
                                e($student->photo ?? '') . '"    

                            data-phone="' .
                                e($student->phone ?? '') . '"

                            data-date-of-birth="' .
                                e($student->date_of_birth ?? '') . '"

                            data-gender="' .
                                e($student->gender ?? '') . '"

                            data-course-id="' .
                                e($student->course_id ?? '') . '"

                            data-semester="' .
                                e($student->semester ?? '') . '"

                            data-address="' .
                                e($student->address ?? '') . '"

                            data-admission-date="' .
                                e($student->admission_date ?? '') . '"

                        >
                            Edit
                        </button>


                        <button
                            type="button"
                            class="btn btn-danger delete-btn"

                            data-id="' . $student->id . '"

                            data-name="' .
                                e(
                                    trim(
                                        $student->first_name . ' ' .
                                        ($student->last_name ?? '')
                                    )
                                ) . '"

                        >
                            Delete
                        </button>

                    </div>

                    ';

                })


                /*Allow HTML */

              ->rawColumns(['photo', 'course_name', 'action'])


                /* Return JSON */

                ->make(true);
        }


        /*
        |--------------------------------------------------------------------------
        | NORMAL PAGE LOAD
        |--------------------------------------------------------------------------
        */

        $courses = Course::orderBy('course_name')->get();


        return view(
            'students.index',
            compact('courses')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $courses = Course::orderBy('course_name')->get();

        return view(
            'students.create',
            compact('courses')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([

            'student_code' =>
                'required|unique:students,student_code',

            'first_name' =>
                'required|string|max:100',

            'last_name' =>
                'nullable|string|max:100',

            'email' =>
                'required|email|unique:students,email',

            'photo' => 
                'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',    

            'phone' =>
                'nullable|string|max:15',

            'date_of_birth' =>
                'nullable|date',

            'gender' =>
                'nullable|string',

            'course_id' =>
                'nullable|exists:courses,id',

            'semester' =>
                'nullable|string|max:50',

            'address' =>
                'nullable|string',

            'admission_date' =>
                'nullable|date',

        ]);
            if ($request->hasFile('photo')) {
                  $validated['photo'] = $request->file('photo')
            ->store('students/photos', 'public');
       }

       $student = Student::create($validated);



        /*
        |--------------------------------------------------------------------------
        | AJAX RESPONSE
        |--------------------------------------------------------------------------
        */

        if ($request->ajax()) {

            return response()->json([

                'success' => true,

                'message' =>
                    'Student added successfully.',

                'student' => $student

            ]);

        }


        return redirect()
            ->route('students.index')
            ->with(
                'success',
                'Student added successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show(Student $student)
    {
        //
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(Student $student)
    {
        $courses = Course::orderBy('course_name')->get();

        return view(
            'students.edit',
            compact(
                'student',
                'courses'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

 
    public function update(Request $request, Student $student)
        {
    // Step 1: Validate student details
      $validated = $request->validate([

        'student_code' => 'required|unique:students,student_code,' . $student->id,

        'first_name' => 'required|string|max:100',

        'last_name' => 'nullable|string|max:100',

        'email' => 'required|email|unique:students,email,' . $student->id,

        'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

        'phone' => 'nullable|string|max:15',

        'date_of_birth' => 'nullable|date',

        'gender' => 'nullable|string',

        'course_id' => 'nullable|exists:courses,id',

        'semester' => 'nullable|string|max:50',

        'address' => 'nullable|string',

        'admission_date' => 'nullable|date',

    ]);

    // Step 2: Keep the old photo path
    $oldPhoto = $student->photo;

    // Step 3: Store the new photo if selected
    if ($request->hasFile('photo')) {

        $newPhoto = $request->file('photo')
            ->store('students/photos', 'public');

        $validated['photo'] = $newPhoto;
    }

    // Step 4: Update student information
    $student->update($validated);

    // Step 5: Delete old photo after successful update
    if (isset($newPhoto) && $oldPhoto) {

        Storage::disk('public')->delete($oldPhoto);

    }

    // Step 6: AJAX response
    if ($request->ajax()) {

        return response()->json([

            'success' => true,

            'message' => 'Student updated successfully.'

        ]);

    }

    return redirect()
        ->route('students.index')
        ->with('success', 'Student updated successfully.');
}


    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Request $request,
        Student $student
    ) {

        $student->delete();


        /*
        |--------------------------------------------------------------------------
        | AJAX RESPONSE
        |--------------------------------------------------------------------------
        */

        if ($request->ajax()) {

            return response()->json([

                'success' => true,

                'message' =>
                    'Student deleted successfully.'

            ]);

        }


        return redirect()
            ->route('students.index')
            ->with(
                'success',
                'Student deleted successfully.'
            );
    }
}