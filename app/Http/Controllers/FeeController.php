<?php

namespace App\Http\Controllers;

use App\Models\Fee;
use App\Models\Student;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class FeeController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | AJAX DATATABLE REQUEST
        |--------------------------------------------------------------------------
        */

        if ($request->ajax()) {

            $fees = Fee::with([
                'student.course'
            ])
            ->select('fees.*');

            return DataTables::eloquent($fees)

                /*
                |--------------------------------------------------------------------------
                | STUDENT COLUMN
                |--------------------------------------------------------------------------
                */

                ->addColumn('student', function ($fee) {

                    if (!$fee->student) {
                        return '
                            <div class="student-name">
                                Unknown Student
                            </div>
                        ';
                    }

                    $studentName = trim(
                        $fee->student->first_name . ' ' .
                        $fee->student->last_name
                    );

                    $email = $fee->student->email ?? '';

                    return '
                        <div class="student-name">
                            ' . e($studentName) . '
                        </div>

                        <small class="student-email">
                            ' . e($email) . '
                        </small>
                    ';
                })


                /*
                |--------------------------------------------------------------------------
                | COURSE COLUMN
                |--------------------------------------------------------------------------
                */

                ->addColumn('course', function ($fee) {

                    if (
                        $fee->student &&
                        $fee->student->course
                    ) {

                        return '
                            <span class="course-name">
                                ' .
                                e(
                                    $fee->student->course->course_name
                                )
                                .
                            '</span>
                        ';
                    }

                    return '
                        <span class="course-name">
                            No Course
                        </span>
                    ';
                })


                /*
                |--------------------------------------------------------------------------
                | TOTAL AMOUNT
                |--------------------------------------------------------------------------
                */

                ->editColumn('total_amount', function ($fee) {

                    return '
                        <span class="fee-amount">
                            ₹' .
                            number_format(
                                $fee->total_amount,
                                2
                            )
                            .
                        '</span>
                    ';
                })


                /*
                |--------------------------------------------------------------------------
                | PAID AMOUNT
                |--------------------------------------------------------------------------
                */

                ->editColumn('paid_amount', function ($fee) {

                    return '
                        <span class="paid-amount">
                            ₹' .
                            number_format(
                                $fee->paid_amount,
                                2
                            )
                            .
                        '</span>
                    ';
                })


                /*
                |--------------------------------------------------------------------------
                | PENDING AMOUNT
                |--------------------------------------------------------------------------
                */

                ->addColumn('pending_amount', function ($fee) {

                    $pending = max(
                        0,
                        $fee->total_amount -
                        $fee->paid_amount
                    );

                    return '
                        <span class="pending-amount">
                            ₹' .
                            number_format(
                                $pending,
                                2
                            )
                            .
                        '</span>
                    ';
                })


                /*
                |--------------------------------------------------------------------------
                | PAYMENT DATE
                |--------------------------------------------------------------------------
                */

                ->editColumn('payment_date', function ($fee) {

                    if (!$fee->payment_date) {
                        return '-';
                    }

                    return \Carbon\Carbon::parse(
                        $fee->payment_date
                    )->format('d M Y');
                })


                /*
                |--------------------------------------------------------------------------
                | PAYMENT METHOD
                |--------------------------------------------------------------------------
                */

                ->editColumn('payment_method', function ($fee) {

                    return $fee->payment_method
                        ? e($fee->payment_method)
                        : '-';
                })


                /*
                |--------------------------------------------------------------------------
                | STATUS
                |--------------------------------------------------------------------------
                */

                ->editColumn('status', function ($fee) {

                    if ($fee->status === 'Paid') {

                        return '
                            <span class="status-badge status-paid">
                                Paid
                            </span>
                        ';
                    }

                    if ($fee->status === 'Partial') {

                        return '
                            <span class="status-badge status-partial">
                                Partial
                            </span>
                        ';
                    }

                    return '
                        <span class="status-badge status-pending">
                            Pending
                        </span>
                    ';
                })


                /*
                |--------------------------------------------------------------------------
                | ACTION BUTTONS
                |--------------------------------------------------------------------------
                */

                ->addColumn('action', function ($fee) {

                    $studentName = 'Unknown Student';

                    if ($fee->student) {

                        $studentName = trim(
                            $fee->student->first_name . ' ' .
                            $fee->student->last_name
                        );
                    }

                    return '

                        <div class="action-buttons">

                            <button
                                type="button"
                                class="btn btn-edit edit-fee-btn"

                                data-update-url="' .
                                    route(
                                        'fees.update',
                                        $fee->id
                                    )
                                    . '"

                                data-student-id="' .
                                    e($fee->student_id)
                                    . '"

                                data-fee-type="' .
                                    e($fee->fee_type)
                                    . '"

                                data-total-amount="' .
                                    e($fee->total_amount)
                                    . '"

                                data-paid-amount="' .
                                    e($fee->paid_amount)
                                    . '"

                                data-payment-date="' .
                                    e($fee->payment_date)
                                    . '"

                                data-payment-method="' .
                                    e($fee->payment_method)
                                    . '"

                                data-status="' .
                                    e($fee->status)
                                    . '"
                            >
                                Edit
                            </button>


                            <button
                                type="button"
                                class="btn btn-danger delete-fee-btn"

                                data-url="' .
                                    route(
                                        'fees.destroy',
                                        $fee->id
                                    )
                                    . '"

                                data-name="' .
                                    e($studentName)
                                    . '"
                            >
                                Delete
                            </button>

                        </div>

                    ';
                })


                /*
                |--------------------------------------------------------------------------
                | RAW HTML COLUMNS
                |--------------------------------------------------------------------------
                */

                ->rawColumns([
                    'student',
                    'course',
                    'total_amount',
                    'paid_amount',
                    'pending_amount',
                    'status',
                    'action'
                ])

                ->orderColumn(
                    'student',
                    function ($query, $order) {

                        $query->join(
                            'students',
                            'students.id',
                            '=',
                            'fees.student_id'
                        )
                        ->orderBy(
                            'students.first_name',
                            $order
                        );
                    }
                )

                ->orderColumn(
                    'course',
                    function ($query, $order) {

                        $query->join(
                            'students as course_students',
                            'course_students.id',
                            '=',
                            'fees.student_id'
                        )
                        ->join(
                            'courses',
                            'courses.id',
                            '=',
                            'course_students.course_id'
                        )
                        ->orderBy(
                            'courses.course_name',
                            $order
                        );
                    }
                )

                ->toJson();
        }


        /*
        |--------------------------------------------------------------------------
        | NORMAL PAGE REQUEST
        |--------------------------------------------------------------------------
        */

        $students = Student::with('course')
            ->orderBy('first_name')
            ->get();

        return view(
            'fees.index',
            compact('students')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $students = Student::with('course')
            ->orderBy('first_name')
            ->get();

        return view(
            'fees.create',
            compact('students')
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

            'student_id'     => 'required|exists:students,id',

            'fee_type'       => 'required|string|max:100',

            'total_amount'   => 'required|numeric|min:0',

            'paid_amount'    => 'required|numeric|min:0',

            'payment_date'   => 'nullable|date',

            'payment_method' => 'nullable|string|max:50',

            'status'         => 'required|in:Paid,Partial,Pending',
        ]);


        /*
        |--------------------------------------------------------------------------
        | PAID AMOUNT VALIDATION
        |--------------------------------------------------------------------------
        */

        if (
            $validated['paid_amount']
            >
            $validated['total_amount']
        ) {

            return back()
                ->withErrors([
                    'paid_amount' =>
                        'Paid amount cannot be greater than total amount.'
                ])
                ->withInput();
        }


        /*
        |--------------------------------------------------------------------------
        | AUTO STATUS
        |--------------------------------------------------------------------------
        */

        if ($validated['paid_amount'] <= 0) {

            $validated['status'] = 'Pending';

        } elseif (
            $validated['paid_amount']
                >=
            $validated['total_amount']
            &&
            $validated['total_amount'] > 0
        ) {

            $validated['status'] = 'Paid';

        } else {

            $validated['status'] = 'Partial';
        }


        /*
        |--------------------------------------------------------------------------
        | CREATE FEE
        |--------------------------------------------------------------------------
        */

        $fee = Fee::create($validated);


        /*
        |--------------------------------------------------------------------------
        | FEE ASSIGNED TRANSACTION
        |--------------------------------------------------------------------------
        */

        Transaction::create([

            'student_id'       => $validated['student_id'],

            'fee_id'           => $fee->id,

            'transaction_type' => 'Fee Assigned',

            'debit'            => $validated['total_amount'],

            'credit'           => 0,

            'payment_method'   => null,

            'transaction_date' => now()->toDateString(),

            'description'      =>
                $validated['fee_type']
                . ' fee assigned',
        ]);


        /*
        |--------------------------------------------------------------------------
        | PAYMENT TRANSACTION
        |--------------------------------------------------------------------------
        */

        if ($validated['paid_amount'] > 0) {

            Transaction::create([

                'student_id'       => $validated['student_id'],

                'fee_id'           => $fee->id,

                'transaction_type' => 'Fee Payment',

                'debit'            => 0,

                'credit'           => $validated['paid_amount'],

                'payment_method'   =>
                    $validated['payment_method'],

                'transaction_date' =>
                    $validated['payment_date']
                    ??
                    now()->toDateString(),

                'description'      =>
                    $validated['fee_type']
                    . ' payment received',
            ]);
        }


        return redirect()
            ->route('fees.index')
            ->with(
                'success',
                'Fee added successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show(Fee $fee)
    {
        $fee->load('student.course');

        return view(
            'fees.show',
            compact('fee')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(Fee $fee)
    {
        $students = Student::with('course')
            ->orderBy('first_name')
            ->get();

        return view(
            'fees.edit',
            compact('fee', 'students')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Fee $fee
    ) {

        $validated = $request->validate([

            'student_id'     =>
                'required|exists:students,id',

            'fee_type'       =>
                'required|string|max:100',

            'total_amount'   =>
                'required|numeric|min:0',

            'paid_amount'    =>
                'required|numeric|min:0',

            'payment_date'   =>
                'nullable|date',

            'payment_method' =>
                'nullable|string|max:50',

            'status'         =>
                'required|in:Paid,Partial,Pending',
        ]);


        /*
        |--------------------------------------------------------------------------
        | VALIDATE PAID AMOUNT
        |--------------------------------------------------------------------------
        */

        if (
            $validated['paid_amount']
            >
            $validated['total_amount']
        ) {

            return back()
                ->withErrors([
                    'paid_amount' =>
                        'Paid amount cannot be greater than total amount.'
                ])
                ->withInput();
        }


        /*
        |--------------------------------------------------------------------------
        | AUTO STATUS
        |--------------------------------------------------------------------------
        */

        if ($validated['paid_amount'] <= 0) {

            $validated['status'] = 'Pending';

        } elseif (
            $validated['paid_amount']
            >=
            $validated['total_amount']
            &&
            $validated['total_amount'] > 0
        ) {

            $validated['status'] = 'Paid';

        } else {

            $validated['status'] = 'Partial';
        }


        /*
        |--------------------------------------------------------------------------
        | OLD PAYMENT
        |--------------------------------------------------------------------------
        */

        $oldPaidAmount =
            $fee->paid_amount;


        /*
        |--------------------------------------------------------------------------
        | NEW PAYMENT
        |--------------------------------------------------------------------------
        */

        $newPaidAmount =
            $validated['paid_amount'];


        /*
        |--------------------------------------------------------------------------
        | UPDATE FEE
        |--------------------------------------------------------------------------
        */

        $fee->update($validated);


        /*
        |--------------------------------------------------------------------------
        | PAYMENT DIFFERENCE
        |--------------------------------------------------------------------------
        */

        $difference =
            $newPaidAmount -
            $oldPaidAmount;


        /*
        |--------------------------------------------------------------------------
        | ADD ONLY ADDITIONAL PAYMENT
        |--------------------------------------------------------------------------
        */

        if ($difference > 0) {

            Transaction::create([

                'student_id' =>
                    $validated['student_id'],

                'fee_id' =>
                    $fee->id,

                'transaction_type' =>
                    'Fee Payment',

                'debit' =>
                    0,

                'credit' =>
                    $difference,

                'payment_method' =>
                    $validated['payment_method'],

                'transaction_date' =>
                    $validated['payment_date']
                    ??
                    now()->toDateString(),

                'description' =>
                    'Additional '
                    .
                    $validated['fee_type']
                    .
                    ' fee payment',
            ]);
        }


        return redirect()
            ->route('fees.index')
            ->with(
                'success',
                'Fee updated successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy(Fee $fee)
    {
        /*
        |--------------------------------------------------------------------------
        | DELETE TRANSACTIONS FIRST
        |--------------------------------------------------------------------------
        */

        $fee->transactions()->delete();


        /*
        |--------------------------------------------------------------------------
        | DELETE FEE
        |--------------------------------------------------------------------------
        */

        $fee->delete();


        return redirect()
            ->route('fees.index')
            ->with(
                'success',
                'Fee and related transactions deleted successfully.'
            );
    }
}