@extends('layouts.app')

@section('title', 'Fees')
@section('page-title', 'Fees Management')

@section('content')

<div class="page-header">

    <div>
        <h2>Fees Management</h2>
        <p>Manage student course fees and payments</p>
    </div>

    <button
        type="button"
        class="btn btn-primary"
        onclick="openAddFeeModal()">

        + Add Fee

    </button>

</div>


{{-- =========================================================
     SUCCESS MESSAGE
========================================================= --}}

@if(session('success'))

    <div class="alert-success">
        {{ session('success') }}
    </div>

@endif


{{-- =========================================================
     VALIDATION ERRORS
========================================================= --}}

@if($errors->any())

    <div class="alert-error">

        <strong>Please fix the following:</strong>

        <ul>

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif



{{-- =========================================================
     FEES TABLE
========================================================= --}}

<div class="table-card">

    <div class="table-responsive">

        <table id="feesTable" class="display">

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Student</th>

                    <th>Course</th>

                    <th>Total Fees</th>

                    <th>Paid</th>

                    <th>Pending</th>

                    <th>Payment Date</th>

                    <th>Payment Method</th>

                    <th>Status</th>

                    <th>Action</th>

                </tr>

            </thead>


            <tbody>

            </tbody>

        </table>

    </div>

</div>



{{-- =========================================================
     ADD FEE MODAL
========================================================= --}}

<div id="addFeeModal" class="modal-overlay">

    <div class="modal-box fee-modal-box">


        {{-- HEADER --}}
        <div class="modal-header">

            <div>

                <h3>Add Fee</h3>

                <p>
                    Add payment record for a student
                </p>

            </div>


            <button
                type="button"
                class="modal-close"
                onclick="closeAddFeeModal()">

                &times;

            </button>

        </div>



        {{-- FORM --}}
        <form
            action="{{ route('fees.store') }}"
            method="POST"
            id="addFeeForm">

            @csrf


            {{-- STUDENT + COURSE --}}
            <div class="form-row">


                {{-- STUDENT --}}
                <div class="form-group">

                    <label>
                        Student <span>*</span>
                    </label>


                    <select
                        name="student_id"
                        id="addStudent"
                        required>

                        <option value="">
                            Select Student
                        </option>


                        @foreach($students as $student)

                            <option
                                value="{{ $student->id }}"

                                data-course-name="{{ $student->course ? $student->course->course_name : 'No Course' }}"

                                data-course-code="{{ $student->course ? $student->course->course_code : '' }}"

                                data-course-fees="{{ $student->course ? $student->course->fees : 0 }}"
                            >

                                {{ $student->first_name }}
                                {{ $student->last_name }}

                                -

                                {{ $student->student_code }}

                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- COURSE --}}
                <div class="form-group">

                    <label>
                        Course
                    </label>


                    <input
                        type="text"
                        id="addCourse"
                        readonly
                        placeholder="Course will appear automatically">

                </div>

            </div>



            {{-- TOTAL + FEE TYPE --}}
            <div class="form-row">


                {{-- TOTAL FEES --}}
                <div class="form-group">

                    <label>
                        Total Course Fees
                    </label>


                    <input
                        type="text"
                        id="addCourseFeesDisplay"
                        value="₹0.00"
                        readonly>


                    <input
                        type="hidden"
                        name="total_amount"
                        id="addTotalAmount"
                        value="0">

                </div>


                {{-- FEE TYPE --}}
                <div class="form-group">

                    <label>
                        Fee Type <span>*</span>
                    </label>


                    <input
                        type="text"
                        name="fee_type"
                        value="Course Fee"
                        required>

                </div>

            </div>



            {{-- PAID + PENDING --}}
            <div class="form-row">


                {{-- PAID --}}
                <div class="form-group">

                    <label>
                        Paid Amount <span>*</span>
                    </label>


                    <input
                        type="number"
                        name="paid_amount"
                        id="addPaidAmount"
                        min="0"
                        step="0.01"
                        value="0"
                        required>

                </div>


                {{-- PENDING --}}
                <div class="form-group">

                    <label>
                        Pending Amount
                    </label>


                    <input
                        type="text"
                        id="addPendingAmountDisplay"
                        value="₹0.00"
                        readonly>

                </div>

            </div>



            {{-- DATE + METHOD --}}
            <div class="form-row">


                {{-- DATE --}}
                <div class="form-group">

                    <label>
                        Payment Date
                    </label>


                    <input
                        type="date"
                        name="payment_date"
                        id="addPaymentDate">

                </div>


                {{-- METHOD --}}
                <div class="form-group">

                    <label>
                        Payment Method
                    </label>


                    <select
                        name="payment_method"
                        id="addPaymentMethod">

                        <option value="">
                            Select Method
                        </option>

                        <option value="Cash">
                            Cash
                        </option>

                        <option value="UPI">
                            UPI
                        </option>

                        <option value="Card">
                            Card
                        </option>

                        <option value="Bank Transfer">
                            Bank Transfer
                        </option>

                    </select>

                </div>

            </div>



            {{-- STATUS --}}
            <div class="form-group">

                <label>
                    Payment Status
                </label>


                <select
                    name="status"
                    id="addStatus">

                    <option value="Pending">
                        Pending
                    </option>

                    <option value="Partial">
                        Partial
                    </option>

                    <option value="Paid">
                        Paid
                    </option>

                </select>

            </div>



            {{-- FOOTER --}}
            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeAddFeeModal()">

                    Cancel

                </button>


                <button
                    type="submit"
                    class="btn btn-primary">

                    Save Fee

                </button>

            </div>

        </form>

    </div>

</div>



{{-- =========================================================
     EDIT FEE MODAL
========================================================= --}}

<div id="editFeeModal" class="modal-overlay">

    <div class="modal-box fee-modal-box">


        {{-- HEADER --}}
        <div class="modal-header">

            <div>

                <h3>Edit Fee</h3>

                <p>
                    Update student payment information
                </p>

            </div>


            <button
                type="button"
                class="modal-close"
                onclick="closeEditFeeModal()">

                &times;

            </button>

        </div>



        {{-- FORM --}}
        <form
            method="POST"
            id="editFeeForm">

            @csrf

            @method('PUT')


            {{-- STUDENT + COURSE --}}
            <div class="form-row">


                {{-- STUDENT --}}
                <div class="form-group">

                    <label>
                        Student <span>*</span>
                    </label>

                    <select
                        name="student_id"
                        id="editStudent"
                        required>

                        <option value="">
                            Select Student
                        </option>


                        @foreach($students as $student)

                            <option
                                value="{{ $student->id }}"

                                data-course-name="{{ $student->course ? $student->course->course_name : 'No Course' }}"

                                data-course-code="{{ $student->course ? $student->course->course_code : '' }}"

                                data-course-fees="{{ $student->course ? $student->course->fees : 0 }}"
                            >

                                {{ $student->first_name }}
                                {{ $student->last_name }}

                                -

                                {{ $student->student_code }}

                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- COURSE --}}
                <div class="form-group">

                    <label>
                        Course
                    </label>


                    <input
                        type="text"
                        id="editCourse"
                        readonly>

                </div>

            </div>



            {{-- TOTAL + TYPE --}}
            <div class="form-row">


                {{-- TOTAL --}}
                <div class="form-group">

                    <label>
                        Total Course Fees
                    </label>


                    <input
                        type="text"
                        id="editCourseFeesDisplay"
                        readonly>


                    <input
                        type="hidden"
                        name="total_amount"
                        id="editTotalAmount">

                </div>


                {{-- TYPE --}}
                <div class="form-group">

                    <label>
                        Fee Type <span>*</span>
                    </label>


                    <input
                        type="text"
                        name="fee_type"
                        id="editFeeType"
                        required>

                </div>

            </div>



            {{-- PAID + PENDING --}}
            <div class="form-row">


                {{-- PAID --}}
                <div class="form-group">

                    <label>
                        Paid Amount <span>*</span>
                    </label>


                    <input
                        type="number"
                        name="paid_amount"
                        id="editPaidAmount"
                        min="0"
                        step="0.01"
                        required>

                </div>


                {{-- PENDING --}}
                <div class="form-group">

                    <label>
                        Pending Amount
                    </label>


                    <input
                        type="text"
                        id="editPendingAmountDisplay"
                        readonly>

                </div>

            </div>



            {{-- DATE + METHOD --}}
            <div class="form-row">


                {{-- DATE --}}
                <div class="form-group">

                    <label>
                        Payment Date
                    </label>


                    <input
                        type="date"
                        name="payment_date"
                        id="editPaymentDate">

                </div>


                {{-- METHOD --}}
                <div class="form-group">

                    <label>
                        Payment Method
                    </label>


                    <select
                        name="payment_method"
                        id="editPaymentMethod">

                        <option value="">
                            Select Method
                        </option>

                        <option value="Cash">
                            Cash
                        </option>

                        <option value="UPI">
                            UPI
                        </option>

                        <option value="Card">
                            Card
                        </option>

                        <option value="Bank Transfer">
                            Bank Transfer
                        </option>

                    </select>

                </div>

            </div>



            {{-- STATUS --}}
            <div class="form-group">

                <label>
                    Payment Status
                </label>


                <select
                    name="status"
                    id="editStatus">

                    <option value="Pending">
                        Pending
                    </option>

                    <option value="Partial">
                        Partial
                    </option>

                    <option value="Paid">
                        Paid
                    </option>

                </select>

            </div>



            {{-- FOOTER --}}
            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeEditFeeModal()">

                    Cancel

                </button>


                <button
                    type="submit"
                    class="btn btn-primary">

                    Update Fee

                </button>

            </div>

        </form>

    </div>

</div>



{{-- =========================================================
     DELETE CONFIRMATION MODAL
========================================================= --}}

<div id="deleteFeeModal" class="modal-overlay">

    <div class="modal-box delete-modal-box">


        <div class="delete-icon">
            !
        </div>


        <h3>
            Delete Fee Record?
        </h3>


        <p>
            Are you sure you want to delete the fee record of
            <strong id="deleteFeeStudentName"></strong>?
        </p>


        <p class="delete-warning">
            This action cannot be undone.
        </p>


        <form
            method="POST"
            id="deleteFeeForm">

            @csrf

            @method('DELETE')


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeDeleteFeeModal()">

                    Cancel

                </button>


                <button
                    type="submit"
                    class="btn btn-danger">

                    Yes, Delete

                </button>

            </div>

        </form>

    </div>

</div>



{{-- =========================================================
     DATATABLE
========================================================= --}}

<link
    rel="stylesheet"
    href="https:cdn.datatables.net/2.3.3/css/dataTables.dataTables.min.css">


<script src="https:code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https:cdn.datatables.net/2.3.3/js/dataTables.min.js"></script>




<script>

document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | YAJRA AJAX DATATABLE
    |--------------------------------------------------------------------------
    */

    const table = $('#feesTable').DataTable({

        processing: true,

        serverSide: true,

        ajax: {
            url: "{{ route('fees.index') }}",
            type: "GET"
        },

        pageLength: 10,

        lengthMenu: [
            [5, 10, 25, 50, 100],
            [5, 10, 25, 50, 100]
        ],

        order: [
            [0, 'desc']
        ],

        columns: [

            /*
            |--------------------------------------------------------------------------
            | ID
            |--------------------------------------------------------------------------
            */

            {
                data: 'id',
                name: 'fees.id',

                render: function (data) {

                    return `
                        <span class="id-badge">
                            ${data}
                        </span>
                    `;
                }
            },


            {
                data: 'student',
                name: 'student'
            },

            {
                data: 'course',
                name: 'course',
                orderable: false
            },


            {
                data: 'total_amount',
                name: 'fees.total_amount'
            },


            {
                data: 'paid_amount',
                name: 'fees.paid_amount'
            },


            {
                data: 'pending_amount',
                name: 'pending_amount',
                orderable: false,
                searchable: false
            },


            {
                data: 'payment_date',
                name: 'fees.payment_date'
            },


            {
                data: 'payment_method',
                name: 'fees.payment_method'
            },


            {
                data: 'status',
                name: 'fees.status'
            },

            {
                data: 'action',
                name: 'action',

                orderable: false,

                searchable: false
            }

        ]

    });


    /*
    |--------------------------------------------------------------------------
    | ADD STUDENT CHANGE
    |--------------------------------------------------------------------------
    */

    document
        .getElementById('addStudent')
        .addEventListener('change', function () {

            updateStudentCourse(
                'addStudent',
                'addCourse',
                'addCourseFeesDisplay',
                'addTotalAmount'
            );

            calculateAddFee();

        });


    /*
    |--------------------------------------------------------------------------
    | ADD PAID AMOUNT
    |--------------------------------------------------------------------------
    */

    document
        .getElementById('addPaidAmount')
        .addEventListener('input', function () {

            calculateAddFee();

        });


    /*
    |--------------------------------------------------------------------------
    | EDIT STUDENT CHANGE
    |--------------------------------------------------------------------------
    */

    document
        .getElementById('editStudent')
        .addEventListener('change', function () {

            updateStudentCourse(
                'editStudent',
                'editCourse',
                'editCourseFeesDisplay',
                'editTotalAmount'
            );

            calculateEditFee();

        });


    /*
    |--------------------------------------------------------------------------
    | EDIT PAID AMOUNT
    |--------------------------------------------------------------------------
    */

    document
        .getElementById('editPaidAmount')
        .addEventListener('input', function () {

            calculateEditFee();

        });


    $('#feesTable').on(
        'click',
        '.edit-fee-btn',
        function () {

            const data = this.dataset;

            const form =
                document.getElementById(
                    'editFeeForm'
                );


            /*
            |--------------------------------------------------------------------------
            | FORM ACTION
            |--------------------------------------------------------------------------
            */

            form.action =
                data.updateUrl;


            /*
            |--------------------------------------------------------------------------
            | STUDENT
            |--------------------------------------------------------------------------
            */

            document
                .getElementById('editStudent')
                .value =
                data.studentId;


            /*
            |--------------------------------------------------------------------------
            | FEE TYPE
            |--------------------------------------------------------------------------
            */

            document
                .getElementById('editFeeType')
                .value =
                data.feeType;


            /*
            |--------------------------------------------------------------------------
            | PAID AMOUNT
            |--------------------------------------------------------------------------
            */

            document
                .getElementById('editPaidAmount')
                .value =
                data.paidAmount;


            /*
            |--------------------------------------------------------------------------
            | PAYMENT DATE
            |--------------------------------------------------------------------------
            */

            document
                .getElementById('editPaymentDate')
                .value =
                data.paymentDate || '';


            /*
            |--------------------------------------------------------------------------
            | PAYMENT METHOD
            |--------------------------------------------------------------------------
            */

            document
                .getElementById('editPaymentMethod')
                .value =
                data.paymentMethod || '';


            /*
            |--------------------------------------------------------------------------
            | UPDATE COURSE
            |--------------------------------------------------------------------------
            */

            updateStudentCourse(
                'editStudent',
                'editCourse',
                'editCourseFeesDisplay',
                'editTotalAmount'
            );


            /*
            |--------------------------------------------------------------------------
            | CALCULATE
            |--------------------------------------------------------------------------
            */

            calculateEditFee();


            /*
            |--------------------------------------------------------------------------
            | OPEN MODAL
            |--------------------------------------------------------------------------
            */

            document
                .getElementById('editFeeModal')
                .classList
                .add('show');

        }
    );


    /*
    |--------------------------------------------------------------------------
    | DELETE BUTTON
    |--------------------------------------------------------------------------
    */

    $('#feesTable').on(
        'click',
        '.delete-fee-btn',
        function () {

            const data =
                this.dataset;


            /*
            |--------------------------------------------------------------------------
            | STUDENT NAME
            |--------------------------------------------------------------------------
            */

            document
                .getElementById(
                    'deleteFeeStudentName'
                )
                .textContent =
                data.name;


            /*
            |--------------------------------------------------------------------------
            | DELETE URL
            |--------------------------------------------------------------------------
            */

            document
                .getElementById(
                    'deleteFeeForm'
                )
                .action =
                data.url;


            /*
            |--------------------------------------------------------------------------
            | OPEN DELETE MODAL
            |--------------------------------------------------------------------------
            */

            document
                .getElementById(
                    'deleteFeeModal'
                )
                .classList
                .add('show');

        }
    );


    /*
    |--------------------------------------------------------------------------
    | CLOSE MODAL OUTSIDE CLICK
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll('.modal-overlay')
        .forEach(function (modal) {

            modal.addEventListener(
                'click',
                function (event) {

                    if (
                        event.target === modal
                    ) {

                        modal
                            .classList
                            .remove('show');

                    }

                }
            );

        });

});


 /*
 |--------------------------------------------------------------------------
 | UPDATE STUDENT COURSE
 |--------------------------------------------------------------------------
 */

function updateStudentCourse(
     studentId,
     courseId,
     feesDisplayId,
     totalAmountId
) {


     const studentSelect =
         document.getElementById(studentId);


     const selectedOption =
         studentSelect.options[
             studentSelect.selectedIndex
         ];


     /*
     | NO STUDENT
     */

     if (
         !selectedOption ||
         !selectedOption.value
     ) {

         document
             .getElementById(courseId)
             .value = '';


         document
             .getElementById(feesDisplayId)
             .value = '₹0.00';


         document
             .getElementById(totalAmountId)
             .value = 0;


         return;

     }


     /*
     | COURSE INFORMATION
     */

     const courseName =
         selectedOption.dataset.courseName
         || 'No Course';


     const courseCode =
         selectedOption.dataset.courseCode
         || '';


     const courseFees =
         parseFloat(
             selectedOption.dataset.courseFees
         ) || 0;


     /*
     | COURSE
     */

     document
         .getElementById(courseId)
         .value =
         courseCode
             ? courseCode + ' - ' + courseName
             : courseName;


     /*
     | DISPLAY FEES
     */

     document
         .getElementById(feesDisplayId)
         .value =
         '₹' +
         courseFees.toLocaleString(
             'en-IN',
             {
                 minimumFractionDigits: 2,
                 maximumFractionDigits: 2
             }
         );


     /*
     | HIDDEN TOTAL
     */

     document
         .getElementById(totalAmountId)
         .value =
         courseFees;

 }



 /*
 |--------------------------------------------------------------------------
 | ADD FEE CALCULATION
 |--------------------------------------------------------------------------
 */

 function calculateAddFee()
 {

     const total =
         parseFloat(
             document
                 .getElementById('addTotalAmount')
                 .value
         ) || 0;


     const paid =
         parseFloat(
             document
                 .getElementById('addPaidAmount')
                 .value
         ) || 0;


     let pending =
         total - paid;


     if (pending < 0) {

         pending = 0;

     }


     document
         .getElementById('addPendingAmountDisplay')
         .value =
         '₹' +
         pending.toLocaleString(
             'en-IN',
             {
                 minimumFractionDigits: 2,
                 maximumFractionDigits: 2
             }
         );


     updateStatus(
         total,
         paid,
         'addStatus'
     );

 }



 /*
 |--------------------------------------------------------------------------
 | EDIT FEE CALCULATION
 |--------------------------------------------------------------------------
 */

 function calculateEditFee()
 {

     const total =
         parseFloat(
             document
                 .getElementById('editTotalAmount')
                 .value
         ) || 0;


     const paid =
         parseFloat(
             document
                 .getElementById('editPaidAmount')
                 .value
         ) || 0;


     let pending =
         total - paid;


     if (pending < 0) {

         pending = 0;

     }


     document
         .getElementById('editPendingAmountDisplay')
         .value =
         '₹' +
         pending.toLocaleString(
             'en-IN',
             {
                 minimumFractionDigits: 2,
                 maximumFractionDigits: 2
             }
         );


     updateStatus(
         total,
         paid,
         'editStatus'
     );

 }



 /*
 |--------------------------------------------------------------------------
 | AUTO STATUS
 |--------------------------------------------------------------------------
 */

 function updateStatus(
     total,
     paid,
     statusId
 )
 {

     const status =
         document.getElementById(statusId);


     if (paid <= 0) {

         status.value = 'Pending';

     }
     else if (
         paid >= total &&
         total > 0
     ) {

         status.value = 'Paid';

     }
     else {

         status.value = 'Partial';

     }

 }



 /*
 |--------------------------------------------------------------------------
 | ADD MODAL OPEN
 |--------------------------------------------------------------------------
 */

 function openAddFeeModal()
 {

     /*
     | RESET FORM
     */

     document
         .getElementById('addFeeForm')
         .reset();


     /*
     | DEFAULT VALUES
     */

     document
         .getElementById('addCourse')
         .value = '';


     document
         .getElementById('addCourseFeesDisplay')
         .value = '₹0.00';


     document
         .getElementById('addTotalAmount')
         .value = 0;


     document
         .getElementById('addPendingAmountDisplay')
         .value = '₹0.00';


     document
         .getElementById('addStatus')
         .value = 'Pending';


     /*
     | OPEN
     */

     document
         .getElementById('addFeeModal')
         .classList
         .add('show');

 }



 /*
 |--------------------------------------------------------------------------
 | ADD MODAL CLOSE
 |--------------------------------------------------------------------------
 */

 function closeAddFeeModal()
 {

     document
         .getElementById('addFeeModal')
         .classList
         .remove('show');

 }



 /*
 |--------------------------------------------------------------------------
 | EDIT MODAL CLOSE
 |--------------------------------------------------------------------------
 */

 function closeEditFeeModal()
 {

     document
         .getElementById('editFeeModal')
         .classList
         .remove('show');

 }



 /*
 |--------------------------------------------------------------------------
 | DELETE MODAL CLOSE
 |--------------------------------------------------------------------------
 */

 function closeDeleteFeeModal()
 {

     document
         .getElementById('deleteFeeModal')
         .classList
         .remove('show');

 }

</script>

@endsection