<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CourseController extends Controller
{

    public function index(Request $request)
    {

        if ($request->ajax()) {

            $courses = Course::select('courses.*');

            return DataTables::eloquent($courses)

                ->editColumn('course_code', function ($course) {

                    return '<span class="course-code">'
                        . e($course->course_code)
                        . '</span>';
                })

                ->editColumn('course_name', function ($course) {

                    return '<strong>'
                        . e($course->course_name)
                        . '</strong>';
                })


                ->editColumn('fees', function ($course) {

                    return '<span class="course-fees">'
                        . '₹' . number_format($course->fees, 2)
                        . '</span>';
                })

                ->editColumn('description', function ($course) {

                    return '<span class="description-text">'
                        . e($course->description ?: 'No description')
                        . '</span>';
                })

                ->addColumn('action', function ($course) {

                    return '

                        <div class="action-buttons">

                            <!-- EDIT BUTTON -->

                            <button
                                type="button"
                                class="btn btn-edit edit-course-btn"

                                data-id="' . $course->id . '"

                                data-update-url="' .
                                    route('courses.update', $course->id) . '"

                                data-course-code="' .
                                    e($course->course_code) . '"

                                data-course-name="' .
                                    e($course->course_name) . '"

                                data-duration="' .
                                    e($course->duration) . '"

                                data-fees="' .
                                    e($course->fees) . '"

                                data-description="' .
                                    e($course->description ?? '') . '"
                            >
                                Edit
                            </button>


                            <!-- DELETE BUTTON -->

                            <button
                                type="button"
                                class="btn btn-danger delete-course-btn"

                                data-id="' . $course->id . '"

                                data-url="' .
                                    route('courses.destroy', $course->id) . '"

                                data-name="' .
                                    e($course->course_name) . '"
                            >
                                Delete
                            </button>

                        </div>

                    ';
                })

                ->rawColumns([
                    'course_code',
                    'course_name',
                    'fees',
                    'description',
                    'action'
                ])

                ->make(true);
        }


        return view('courses.index');
    }


    public function create()
    {
        return view('courses.index');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([

            'course_code' =>
                'required|string|max:50|unique:courses,course_code',

            'course_name' =>
                'required|string|max:150',

            'duration' =>
                'required|string|max:50',

            'fees' =>
                'required|numeric|min:0',

            'description' =>
                'nullable|string',

        ]);


        $course = Course::create($validated);

        if ($request->ajax()) {

            return response()->json([

                'success' => true,

                'message' =>
                    'Course added successfully.',

                'course' => $course

            ]);
        }


        return redirect()
            ->route('courses.index')
            ->with('success', 'Course added successfully.');
    }


    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }


    public function edit(Course $course)
    {
        return response()->json($course);
    }


    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([

            'course_code' =>
                'required|string|max:50|unique:courses,course_code,' . $course->id,

            'course_name' =>
                'required|string|max:150',

            'duration' =>
                'required|string|max:50',

            'fees' =>
                'required|numeric|min:0',

            'description' =>
                'nullable|string',

        ]);


        $course->update($validated);


        if ($request->ajax()) {

            return response()->json([

                'success' => true,

                'message' =>
                    'Course updated successfully.'

            ]);
        }


        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }


    public function destroy(Request $request, Course $course)
    {
        $course->delete();
            

        if ($request->ajax()) {

            return response()->json([

                'success' => true,

                'message' =>
                    'Course deleted successfully.'

            ]);
        }


        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}