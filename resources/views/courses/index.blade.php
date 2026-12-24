@extends('layouts.app')

@section('title', 'Courses')
@section('page-title', 'Courses')

@section('content')

<!-- DataTables CSS -->
<link rel="stylesheet"
    href="https://cdn.datatables.net/2.3.3/css/dataTables.dataTables.min.css">

<div class="page-header">
    <div>
        <h1>Courses</h1>
        <p>Manage all courses of the college</p>
    </div>

    <button type="button" class="btn btn-primary" id="openAddModal">
        + Add Course
    </button>
</div>


<!-- Success Message -->
@if(session('success'))
<div class="alert-success">
    {{ session('success') }}
</div>
@endif


<!-- Validation Errors -->
@if($errors->any())
<div class="alert-error">
    <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif


<!-- Course Table -->

<div class="table-card">

    <div class="table-responsive">

        <table id="coursesTable" class="display">

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Course Code</th>

                    <th>Course Name</th>

                    <th>Duration</th>

                    <th>Fees</th>

                    <th>Description</th>

                    <th>Action</th>

                </tr>

            </thead>


            <tbody>

                {{-- Yajra DataTables will load rows here --}}

            </tbody>

        </table>

    </div>

</div>

</div>

</div>



<!--  ADD COURSE MODAL -->

<div class="modal-overlay" id="addCourseModal">

    <div class="modal-box">

        <div class="modal-header">

            <div>
                <h2>Add New Course</h2>
                <p>Create a new college course</p>
            </div>

            <button type="button"
                class="modal-close"
                id="closeAddModal">
                &times;
            </button>

        </div>


        <form action="{{ route('courses.store') }}"
            method="POST">

            @csrf

            <div class="form-row">

                <!-- Course Code -->
                <div class="form-group">

                    <label>Course Code</label>

                    <input
                        type="text"
                        name="course_code"
                        placeholder="Example: BCA001"
                        required>

                </div>


                <!-- Course Name -->
                <div class="form-group">

                    <label>Course Name</label>

                    <input
                        type="text"
                        name="course_name"
                        placeholder="Example: Bachelor of Computer Application"
                        required>

                </div>

            </div>


            <div class="form-row">

                <!-- Duration -->
                <div class="form-group">

                    <label>Duration</label>

                    <input
                        type="text"
                        name="duration"
                        placeholder="Example: 3 Years"
                        required>

                </div>


                <!-- Fees -->
                <div class="form-group">

                    <label>Fees</label>

                    <input
                        type="number"
                        name="fees"
                        placeholder="Example: 60000"
                        min="0"
                        step="0.01"
                        required>

                </div>

            </div>


            <!-- Description -->
            <div class="form-group">

                <label>Description</label>

                <textarea
                    name="description"
                    rows="4"
                    placeholder="Enter course description"></textarea>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    id="cancelAddModal">
                    Cancel
                </button>

                <button
                    type="submit"
                    class="btn btn-primary">
                    Save Course
                </button>

            </div>

        </form>

    </div>

</div>



<!-- EDIT COURSE MODAL -->

<div class="modal-overlay" id="editCourseModal">

    <div class="modal-box">

        <div class="modal-header">

            <div>
                <h2>Edit Course</h2>
                <p>Update course information</p>
            </div>

            <button type="button"
                class="modal-close"
                id="closeEditModal">
                &times;
            </button>

        </div>


        <form
            id="editCourseForm"
            method="POST">

            @csrf

            @method('PUT')


            <div class="form-row">

                <!-- Course Code -->
                <div class="form-group">

                    <label>Course Code</label>

                    <input
                        type="text"
                        name="course_code"
                        id="edit_course_code"
                        required>

                </div>


                <!-- Course Name -->
                <div class="form-group">

                    <label>Course Name</label>

                    <input
                        type="text"
                        name="course_name"
                        id="edit_course_name"
                        required>

                </div>

            </div>


            <div class="form-row">

                <!-- Duration -->
                <div class="form-group">

                    <label>Duration</label>

                    <input
                        type="text"
                        name="duration"
                        id="edit_duration"
                        required>

                </div>


                <!-- Fees -->
                <div class="form-group">

                    <label>Fees</label>

                    <input
                        type="number"
                        name="fees"
                        id="edit_fees"
                        min="0"
                        step="0.01"
                        required>

                </div>

            </div>


            <!-- Description -->
            <div class="form-group">

                <label>Description</label>

                <textarea
                    name="description"
                    id="edit_description"
                    rows="4"></textarea>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    id="cancelEditModal">
                    Cancel
                </button>

                <button
                    type="submit"
                    class="btn btn-primary">
                    Update Course
                </button>

            </div>

        </form>

    </div>

</div>



<!--  DELETE COURSE MODAL -->

<div class="modal-overlay" id="deleteCourseModal">

    <div class="delete-modal-box">

        <div class="delete-icon">
            !
        </div>

        <h2>Delete Course?</h2>

        <p>
            Are you sure you want to delete
            <strong id="deleteCourseName"></strong>?
        </p>

        <p class="delete-warning">
            This action cannot be undone.
        </p>


        <form
            id="deleteCourseForm"
            method="POST">

            @csrf

            @method('DELETE')


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    id="cancelDeleteModal">
                    Cancel
                </button>

                <button
                    type="submit"
                    class="btn btn-danger">
                    Delete Course
                </button>

            </div>

        </form>

    </div>

</div>



<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/2.3.3/js/dataTables.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        /* DATATABLE */

        let table = new DataTable('#coursesTable', {

            processing: true,

            serverSide: true,

            ajax: "{{ route('courses.index') }}",


            /*PAGINATION */

            pageLength: 10,

            lengthMenu: [

                [5, 10, 25, 50, 100, 200],

                [5, 10, 25, 50, 100, 200]

            ],


            /*DEFAULT ORDER */

            order: [

                [0, 'desc']

            ],


            /*COLUMNS  */

            columns: [

                {
                    data: 'id',
                    name: 'id'
                },


                {
                    data: 'course_code',
                    name: 'course_code'
                },


                {
                    data: 'course_name',
                    name: 'course_name'
                },


                {
                    data: 'duration',
                    name: 'duration'
                },


                {
                    data: 'fees',
                    name: 'fees'
                },


                {
                    data: 'description',
                    name: 'description'
                },


                {
                    data: 'action',
                    name: 'action',

                    orderable: false,

                    searchable: false
                }

            ]

        });


        /* ADD COURSE MODAL */

        const addModal =
            document.getElementById('addCourseModal');


        const openAdd =
            document.getElementById('openAddModal');


        const closeAdd =
            document.getElementById('closeAddModal');


        const cancelAdd =
            document.getElementById('cancelAddModal');


        openAdd.addEventListener('click', function() {

            addModal.classList.add('show');

        });


        closeAdd.addEventListener('click', function() {

            addModal.classList.remove('show');

        });


        cancelAdd.addEventListener('click', function() {

            addModal.classList.remove('show');

        });



        /*

        | EDIT COURSE MODAL

        */

        const editModal =
            document.getElementById('editCourseModal');


        const editForm =
            document.getElementById('editCourseForm');



        /*

        | EVENT DELEGATION

        |
        | Yajra dynamically creates table rows.
        | Therefore querySelectorAll() is not reliable here.
        |
        */

        $('#coursesTable').on(
            'click',
            '.edit-course-btn',
            function() {


                /*
        
                | GET BUTTON DATA
        
                */

                const button = this;


                /*
        
                | SET FORM ACTION
        
                */

                editForm.action =
                    button.dataset.updateUrl;


                /*
        
                | FILL FORM
        
                */

                document.getElementById(
                        'edit_course_code'
                    ).value =
                    button.dataset.courseCode;


                document.getElementById(
                        'edit_course_name'
                    ).value =
                    button.dataset.courseName;


                document.getElementById(
                        'edit_duration'
                    ).value =
                    button.dataset.duration;


                document.getElementById(
                        'edit_fees'
                    ).value =
                    button.dataset.fees;


                document.getElementById(
                        'edit_description'
                    ).value =
                    button.dataset.description || '';


                /* SHOW MODAL */

                editModal.classList.add('show');

            }
        );



        /*CLOSE EDIT MODAL */

        document
            .getElementById('closeEditModal')
            .addEventListener('click', function() {

                editModal.classList.remove('show');

            });


        document
            .getElementById('cancelEditModal')
            .addEventListener('click', function() {

                editModal.classList.remove('show');

            });



        /*AJAX UPDATE*/

        $('#editCourseForm').on(
            'submit',
            function(event) {

                event.preventDefault();


                /*FORM */

                const form =
                    this;


                const url =
                    form.action;


                /* AJAX */

                $.ajax({

                    url: url,

                    type: 'PUT',

                    data: {

                        course_code: $('#edit_course_code').val(),

                        course_name: $('#edit_course_name').val(),

                        duration: $('#edit_duration').val(),

                        fees: $('#edit_fees').val(),

                        description: $('#edit_description').val()

                    },



                    success: function(response) {

                        editModal.classList.remove('show');

                        table.ajax.reload(
                            null,
                            false
                        );


                        /* SUCCESS MESSAGE */

                        showSuccessMessage(
                            response.message
                        );

                    },


                    /*ERROR  */
    
                    error: function(xhr) {

                        if (xhr.status === 422) {

                            let errors =
                                xhr.responseJSON.errors;


                            let message =
                                'Please check the entered data.';


                            if (errors.course_code) {

                                message =
                                    errors.course_code[0];

                            } else if (errors.course_name) {

                                message =
                                    errors.course_name[0];

                            } else if (errors.duration) {

                                message =
                                    errors.duration[0];

                            } else if (errors.fees) {

                                message =
                                    errors.fees[0];

                            }


                            alert(message);

                        } else {

                            alert(
                                'Something went wrong while updating the course.'
                            );

                        }

                    }

                });

            }
        );



        /*DELETE COURSE MODAL */

        const deleteModal =
            document.getElementById('deleteCourseModal');


        const deleteName =
            document.getElementById('deleteCourseName');


        let deleteUrl = '';



        /*OPEN DELETE MODAL  */

        $('#coursesTable').on(
            'click',
            '.delete-course-btn',
            function() {


                const button = this;


                /* STORE DELETE URL  */

                deleteUrl =
                    button.dataset.url;


                /*COURSE NAME */

                deleteName.textContent =
                    button.dataset.name;


                /*SHOW MODAL  */

                deleteModal.classList.add('show');

            }
        );



        /* CANCEL DELETE */

        document
            .getElementById('cancelDeleteModal')
            .addEventListener('click', function() {

                deleteModal.classList.remove('show');

            });



        /* CONFIRM DELETE */

        $('#deleteCourseForm').on(
            'submit',
            function(event) {

                event.preventDefault();


                $.ajax({

                    url: deleteUrl,

                    type: 'DELETE',


                    /*SUCCESS*/

                    success: function(response) {

                        /*CLOSE MODAL*/

                        deleteModal.classList.remove('show');
                
                        table.ajax.reload(
                            null,
                            false
                        );


                        /*SUCCESS MESSAGE  */

                        showSuccessMessage(
                            response.message
                        );

                    },


                    /* ERROR */

                    error: function(xhr) {

                        alert(
                            'Something went wrong while deleting the course.'
                        );

                    }

                });

            }
        );



        /* CLOSE MODAL WHEN CLICKING OUTSIDE */

        window.addEventListener(
            'click',
            function(event) {


                if (event.target === addModal) {

                    addModal.classList.remove('show');

                }


                if (event.target === editModal) {

                    editModal.classList.remove('show');

                }


                if (event.target === deleteModal) {

                    deleteModal.classList.remove('show');

                }

            }
        );



        /* SUCCESS MESSAGE  */

        function showSuccessMessage(message) {


            /* Create message element */

            let messageBox =
                document.getElementById('ajaxSuccessMessage');


            if (!messageBox) {


                messageBox =
                    document.createElement('div');


                messageBox.id =
                    'ajaxSuccessMessage';


                messageBox.className =
                    'alert-success';


                document
                    .querySelector('.page-header')
                    .after(messageBox);

            }


            messageBox.textContent =
                message;


            messageBox.style.display =
                'block';


            /* Hide after 3 seconds   */

            setTimeout(function() {

                messageBox.style.display =
                    'none';

            }, 3000);

        }


    });
</script>

@endsection