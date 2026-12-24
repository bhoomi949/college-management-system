@extends('layouts.app')

@section('title', 'Students')
@section('page-title', 'Students')


@section('content')


<div class="page-header">

    <div class="page-title" style="margin-bottom: 0;">

        <h1>Students</h1>

        <p>Manage all students</p>

    </div>


    <a
        href="{{ route('students.create') }}"
        class="btn"
    >
        + Add Student
    </a>

</div>



{{-- =========================================================
     SUCCESS MESSAGE
========================================================= --}}

<div
    id="successMessage"
    class="success-message"
    style="display:none;"
></div>



{{-- =========================================================
     STUDENT TABLE
========================================================= --}}

<div class="section">

    <div class="table-container">

        <table
            id="studentsTable"
            class="display"
            style="width:100%;"
        >

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Student Code</th>

                    <th>Photo</th>

                    <th>Student Name</th>

                    <th>Email</th>

                    <th>Phone</th>

                    <th>Course</th>

                    <th>Semester</th>

                    <th>Admission Date</th>

                    <th>Action</th>

                </tr>

            </thead>


            <tbody>

                {{--

                    Yajra DataTables
                    will load rows here using AJAX.

                --}}

            </tbody>

        </table>

    </div>

</div>



{{-- =========================================================
     EDIT STUDENT MODAL
========================================================= --}}

<div
    id="editModal"
    class="modal-overlay"
>

    <div class="modal-box">


        {{-- HEADER --}}

        <div class="modal-header">

            <div>

                <h2>Edit Student</h2>

                <p>Update student information</p>

            </div>


            <button
                type="button"
                class="modal-close"
                id="closeEdit"
            >

                &times;

            </button>

        </div>



        {{-- FORM --}}

        <form
            id="editStudentForm"
        >

            @csrf


            <input
                type="hidden"
                id="edit_student_id"
            >


            {{-- STUDENT CODE --}}

            <div class="form-group">

                <label>
                    Student Code
                </label>

                <input
                    type="text"
                    id="edit_student_code"
                    name="student_code"
                    required
                >

                <span
                    class="error-text"
                    id="error_student_code"
                ></span>

            </div>


                <!-- Student Photo -->
                <div class="form-group">

                    <label>Current Student Photo</label>

                    <div style="margin-bottom: 12px;">
                        <img
                            id="edit_photo_preview"
                            src=""
                            alt="Student Photo"
                            width="90"
                            height="90"
                            style="border-radius: 50%; object-fit: cover; display: none;"
                        >

                        <span id="no_photo_text">No Photo Uploaded</span>
                    </div>

                    <label>Choose New Photo</label>

                    <input
                        type="file"
                        name="photo"
                        id="edit_photo"
                        accept="image/jpeg,image/png,image/jpg,image/webp"
                    >

                    <span class="error-text" id="error_photo"></span>

                </div>


            {{-- FIRST NAME --}}

            <div class="form-group">

                <label>
                    First Name
                </label>

                <input
                    type="text"
                    id="edit_first_name"
                    name="first_name"
                    required
                >

                <span
                    class="error-text"
                    id="error_first_name"
                ></span>

            </div>



            {{-- LAST NAME --}}

            <div class="form-group">

                <label>
                    Last Name
                </label>

                <input
                    type="text"
                    id="edit_last_name"
                    name="last_name"
                >

            </div>



            {{-- EMAIL --}}

            <div class="form-group">

                <label>
                    Email
                </label>

                <input
                    type="email"
                    id="edit_email"
                    name="email"
                    required
                >

                <span
                    class="error-text"
                    id="error_email"
                ></span>

            </div>



            {{-- PHONE --}}

            <div class="form-group">

                <label>
                    Phone
                </label>

                <input
                    type="text"
                    id="edit_phone"
                    name="phone"
                >

            </div>



            {{-- DATE OF BIRTH --}}

            <div class="form-group">

                <label>
                    Date of Birth
                </label>

                <input
                    type="date"
                    id="edit_date_of_birth"
                    name="date_of_birth"
                >

            </div>



            {{-- GENDER --}}

            <div class="form-group">

                <label>
                    Gender
                </label>

                <select
                    id="edit_gender"
                    name="gender"
                >

                    <option value="">
                        Select Gender
                    </option>

                    <option value="Male">
                        Male
                    </option>

                    <option value="Female">
                        Female
                    </option>

                    <option value="Other">
                        Other
                    </option>

                </select>

            </div>



            {{-- COURSE --}}

            <div class="form-group">

                <label>
                    Course
                </label>

                <select
                    id="edit_course_id"
                    name="course_id"
                >

                    <option value="">
                        Select Course
                    </option>


                    @foreach($courses as $course)

                        <option
                            value="{{ $course->id }}"
                        >

                            {{ $course->course_code }}
                            -
                            {{ $course->course_name }}

                        </option>

                    @endforeach

                </select>

            </div>



            {{-- SEMESTER --}}

            <div class="form-group">

                <label>
                    Semester
                </label>

                <select
                    id="edit_semester"
                    name="semester"
                >

                    <option value="">
                        Select Semester
                    </option>


                    @for($i = 1; $i <= 8; $i++)

                        <option value="{{ $i }}">

                            Semester {{ $i }}

                        </option>

                    @endfor

                </select>

            </div>



            {{-- ADDRESS --}}

            <div class="form-group">

                <label>
                    Address
                </label>

                <textarea
                    id="edit_address"
                    name="address"></textarea>

            </div>



            {{-- ADMISSION DATE --}}

            <div class="form-group">

                <label>
                    Admission Date
                </label>

                <input
                    type="date"
                    id="edit_admission_date"
                    name="admission_date"
                >

            </div>



            {{-- FOOTER --}}

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    id="cancelEdit">
                    Cancel
                </button>


                <button
                    type="submit"
                    class="btn"
                    id="updateStudentBtn"
                >
                    Update Student
                </button>

            </div>


        </form>

    </div>

</div>



{{-- DELETE MODAL --}}

<div
    id="deleteModal"
    class="modal-overlay"
>

    <div class="delete-modal-box">


        <div class="delete-icon">
            !
        </div>


        <h2>
            Delete Student?
        </h2>


        <p>

            Are you sure you want to delete

            <strong id="deleteStudentName"></strong>?

        </p>


        <p class="delete-warning">

            This action cannot be undone.

        </p>


        <div class="modal-footer">


            <button
                type="button"
                class="btn btn-secondary"
                id="cancelDelete"
            >

                Cancel

            </button>


            <button
                type="button"
                class="btn btn-danger"
                id="confirmDelete"
            >

                Yes, Delete

            </button>


        </div>

    </div>

</div>



{{--  DATATABLE CSS --}}

<link  rel="stylesheet"  href="https://cdn.datatables.net/2.3.3/css/dataTables.dataTables.min.css">



{{-- JQUERY --}}

<script
    src="https://code.jquery.com/jquery-3.7.1.min.js"
></script>



{{--  DATATABLE JS --}}

<script
    src="https://cdn.datatables.net/2.3.3/js/dataTables.min.js"></script>



<script>

$(document).ready(function () {

    /*YAJRA DATATABLE */

    let table = $('#studentsTable').DataTable({

        processing: true,

        serverSide: true,

        ajax: "{{ route('students.index') }}",


        /* PAGE LENGTH  */

        pageLength: 10,


        /*ENTRIES MENU */

        lengthMenu: [

            [5, 10, 25, 50, 100],

            [5, 10, 25, 50, 100]

        ],


        /* DEFAULT SORTING*/

        order: [

            [0, 'desc']

        ],


        /*COLUMNS */

        columns: [

            {
                data: 'id',
                name: 'id'
            },

            {
                data: 'student_code',
                name: 'student_code'
            },

            {
                data: 'photo',
                name: 'photo',
                orderable: false,
                searchable: false
            },   

            {
                data: 'student_name',
                name: 'first_name'
            },


            {
                data: 'email',
                name: 'email'
            },


            {
                data: 'phone',
                name: 'phone'
            },


            {
                data: 'course_name',
                name: 'course.course_name',
                orderable: false
            },


            {
                data: 'semester',
                name: 'semester'
            },


            {
                data: 'admission_date',
                name: 'admission_date'
            },


            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }

        ]

    });

    /* EDIT BUTTON*/

    $('#studentsTable').on(
        'click',
        '.edit-btn',
        function () {

            let button = this;


            /* OPEN MODAL */

            $('#editModal').addClass('show');


            /*STORE STUDENT ID */

            $('#edit_student_id').val(
                button.dataset.id
            );


            /*FILL FORM */

            $('#edit_student_code').val(
                button.dataset.studentCode || ''
            );


            $('#edit_first_name').val(
                button.dataset.firstName || ''
            );


            $('#edit_last_name').val(
                button.dataset.lastName || ''
            );


            $('#edit_email').val(
                button.dataset.email || ''
            );

              // Load current student photo

            let photo = button.dataset.photo;

            if (photo) {

                $('#edit_photo_preview')
                    .attr('src', "{{ asset('storage') }}/" + photo)
                    .show();

                $('#no_photo_text').hide();

            } else {

                $('#edit_photo_preview').hide();

                $('#no_photo_text').show();

            }

            // Reset new photo selection

            $('#edit_photo').val('');

            $('#edit_phone').val(
                button.dataset.phone || ''
            );


            $('#edit_date_of_birth').val(
                button.dataset.dateOfBirth || ''
            );


            $('#edit_gender').val(
                button.dataset.gender || ''
            );


            $('#edit_course_id').val(
                button.dataset.courseId || ''
            );


            $('#edit_semester').val(
                button.dataset.semester || ''
            );


            $('#edit_address').val(
                button.dataset.address || ''
            );


            $('#edit_admission_date').val(
                button.dataset.admissionDate || ''
            );

        }
    );

 
/* UPDATE STUDENT USING AJAX */

$('#editStudentForm').on('submit', function (event) {

    event.preventDefault();

    let studentId = $('#edit_student_id').val();

    let url = "{{ url('/students') }}/" + studentId;

    let updateButton = $('#updateStudentBtn');

    updateButton.prop('disabled', true).text('Updating...');

    $('.error-text').text('');

    // Collect all form fields, including the selected photo
    let formData = new FormData(this);

    // Laravel method spoofing: POST request handled as PUT
    formData.append('_method', 'PUT');

    $.ajax({

        url: url,

        type: 'POST',

        data: formData,

        processData: false,

        contentType: false,

        success: function (response) {

            $('#editModal').removeClass('show');

            table.ajax.reload(null, false);

            showSuccessMessage(response.message);

        },

        error: function (xhr) {

            if (xhr.status === 422) {

                let errors = xhr.responseJSON.errors;

                $.each(errors, function (field, messages) {

                    $('#error_' + field).text(messages[0]);

                });

            } else {

                alert('Something went wrong.');

            }

        },

        complete: function () {

            updateButton.prop('disabled', false).text('Update Student');

        }

    });

});




    /*CLOSE EDIT MODAL*/

    $('#closeEdit, #cancelEdit').on(
        'click',
        function () {

            $('#editModal')
                .removeClass('show');

        }
    );



    /* OUTSIDE EDIT MODAL CLICK */

    $('#editModal').on(
        'click',
        function (event) {

            if (event.target === this) {

                $(this).removeClass('show');

            }

        }
    );

    /* DELETE BUTTON*/

    let deleteStudentId = null;


    $('#studentsTable').on(
        'click',
        '.delete-btn',
        function () {


            /*
            | Get ID
            */

            deleteStudentId =
                this.dataset.id;


            /*
            | Get Student Name
            */

            $('#deleteStudentName').text(
                this.dataset.name
            );


            /*
            | Open Modal
            */

            $('#deleteModal')
                .addClass('show');

        }
    );



    /*
    |--------------------------------------------------------------------------
    | CONFIRM DELETE
    |--------------------------------------------------------------------------
    */

    $('#confirmDelete').on(
        'click',
        function () {


            if (!deleteStudentId) {

                return;

            }


            let button = $(this);


            button
                .prop('disabled', true)
                .text('Deleting...');


            /*
            |--------------------------------------------------------------------------
            | AJAX DELETE
            |--------------------------------------------------------------------------
            */

            $.ajax({

                url:
                    "{{ url('/students') }}/"
                    + deleteStudentId,

                type: 'DELETE',


                success: function (response) {


                    /* Close modal */

                    $('#deleteModal')
                        .removeClass('show');

                    table.ajax.reload(
                        null,
                        false
                    );


                    showSuccessMessage(
                        response.message
                    );


                    deleteStudentId = null;

                },


                error: function () {

                    alert(
                        'Unable to delete student.'
                    );

                },


                complete: function () {

                    button
                        .prop('disabled', false)
                        .text('Yes, Delete');

                }

            });

        }
    );

    $('#cancelDelete').on(
        'click',
        function () {

            $('#deleteModal')
                .removeClass('show');

            deleteStudentId = null;

        }
    );

    $('#deleteModal').on(
        'click',
        function (event) {

            if (event.target === this) {

                $(this).removeClass('show');

                deleteStudentId = null;

            }

        }
    );


    function showSuccessMessage(message)
    {

        $('#successMessage')
            .text(message)
            .fadeIn();


        setTimeout(function () {

            $('#successMessage')
                .fadeOut();

        }, 3000);

    }


});

</script>


@endsection