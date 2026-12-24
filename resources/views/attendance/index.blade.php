@extends('layouts.app')

@section('title', 'Attendance')
@section('page-title', 'Attendance')

@section('content')

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.3/css/dataTables.dataTables.min.css">


<!-- PAGE HEADER -->

<div class="page-header">

    <div>
        <h1>Attendance</h1>
        <p>Manage student attendance</p>
    </div>
    <div style="display: flex; gap: 10px;">

        <a href="{{ route('attendance.export') }}" class="btn btn-success">
            Export Excel
        </a>

        <button type="button"
            class="btn btn-primary"
            id="openAddModal">

            + Add Attendance

        </button>
    </div>

</div>


<!-- SUCCESS MESSAGE -->

@if(session('success'))

<div class="alert-success">
    {{ session('success') }}
</div>

@endif


<!--  VALIDATION ERRORS -->

@if($errors->any())

<div class="alert-error">

    <ul>

        @foreach($errors->all() as $error)

        <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif


<!--
     ATTENDANCE TABLE -->

<div class="table-card">


    <div class="table-responsive">

        <table id="attendanceTable" class="display">

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Student Name</th>

                    <th>Attendance Date</th>

                    <th>Status</th>

                    <th>Action</th>

                </tr>

            </thead>


            <tbody>

                {{-- Yajra DataTables will load records here --}}

            </tbody>

        </table>

    </div>

</div>


<!--===
     ADD ATTENDANCE MODAL=== -->

<div class="modal-overlay"
    id="addAttendanceModal">


    <div class="modal-box">


        <!-- HEADER -->

        <div class="modal-header">

            <div>

                <h2>Add Attendance</h2>

                <p>Mark attendance for students</p>

            </div>


            <button type="button"
                class="modal-close"
                id="closeAddModal">

                &times;

            </button>

        </div>



        <!-- FORM -->

        <form action="{{ route('attendance.store') }}"
            method="POST">

            @csrf


            <!-- DATE -->

            <div class="form-group">

                <label>
                    Attendance Date
                </label>

                <input
                    type="date"
                    name="attendance_date"

                    value="{{ date('Y-m-d') }}"

                    required>

            </div>



            <!-- STATUS -->

            <div class="form-group">

                <label>
                    Status
                </label>

                <select
                    name="status"
                    required>

                    <option value="">
                        Select Status
                    </option>

                    <option value="Present">
                        Present
                    </option>

                    <option value="Absent">
                        Absent
                    </option>

                </select>

            </div>



            <!-- SELECT ALL -->

            <div class="student-select-header">

                <label>

                    <input
                        type="checkbox"
                        id="selectAllStudents">

                    Select All Students

                </label>

            </div>



            <!-- STUDENT LIST -->

            <div class="student-list">

                @foreach($students as $student)

                <label class="student-item">

                    <input
                        type="checkbox"

                        name="student_ids[]"

                        value="{{ $student->id }}"

                        class="student-checkbox">


                    <span>

                        {{ $student->last_name }}

                    </span>

                </label>

                @endforeach

            </div>



            <!-- FOOTER -->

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

                    Save Attendance

                </button>

            </div>


        </form>

    </div>

</div>



<!--===
     EDIT ATTENDANCE MODAL=== -->

<div class="modal-overlay"
    id="editAttendanceModal">


    <div class="modal-box">


        <!-- HEADER -->

        <div class="modal-header">

            <div>

                <h2>Edit Attendance</h2>

                <p>Update attendance information</p>

            </div>


            <button type="button"
                class="modal-close"
                id="closeEditModal">

                &times;

            </button>

        </div>



        <!-- FORM -->

        <form
            id="editAttendanceForm"

            method="POST">

            @csrf

            @method('PUT')



            <!-- STUDENT -->

            <div class="form-group">

                <label>
                    Student
                </label>

                <select
                    name="student_id"

                    id="edit_student_id"

                    required>

                    <option value="">
                        Select Student
                    </option>


                    @foreach($students as $student)

                    <option
                        value="{{ $student->id }}">

                        {{ $student->first_name }}

                    </option>

                    @endforeach

                </select>

            </div>



            <!-- DATE -->

            <div class="form-group">

                <label>
                    Attendance Date
                </label>

                <input
                    type="date"

                    name="attendance_date"

                    id="edit_attendance_date"

                    required>

            </div>



            <!-- STATUS -->

            <div class="form-group">

                <label>
                    Status
                </label>

                <select
                    name="status"

                    id="edit_status"

                    required>

                    <option value="Present">
                        Present
                    </option>

                    <option value="Absent">
                        Absent
                    </option>

                </select>

            </div>



            <!-- FOOTER -->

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

                    Update Attendance

                </button>

            </div>


        </form>

    </div>

</div>



<!--===
     DELETE ATTENDANCE MODAL=== -->

<div class="modal-overlay"
    id="deleteAttendanceModal">


    <div class="delete-modal-box">


        <div class="delete-icon">
            !
        </div>


        <h2>
            Delete Attendance?
        </h2>


        <p>

            Are you sure you want to delete attendance
            of

            <strong id="deleteAttendanceName"></strong>?

        </p>


        <p class="delete-warning">

            This action cannot be undone.

        </p>



        <form
            id="deleteAttendanceForm"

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

                    Delete Attendance

                </button>


            </div>

        </form>

    </div>

</div>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/2.3.3/js/dataTables.min.js"></script>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        $(document).ready(function() {

            let table = new DataTable('#attendanceTable', {

                processing: true,
                serverSide: true,

                ajax: "{{ route('attendance.index') }}",

                pageLength: 10,

                lengthMenu: [
                    [5, 10, 25, 50, 100],
                    [5, 10, 25, 50, 100]
                ],

                order: [
                    [0, 'desc']
                ],

                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'student_name',
                        name: 'student_name'
                    },
                    {
                        data: 'attendance_date',
                        name: 'attendance_date'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]

            });

        });

        /* ADD ATTENDANCE MODAL*/

        const addModal =
            document.getElementById(
                'addAttendanceModal'
            );


        document
            .getElementById('openAddModal')
            .addEventListener(
                'click',
                function() {

                    addModal.classList.add('show');

                }
            );


        document
            .getElementById('closeAddModal')
            .addEventListener(
                'click',
                function() {

                    addModal.classList.remove('show');

                }
            );


        document
            .getElementById('cancelAddModal')
            .addEventListener(
                'click',
                function() {

                    addModal.classList.remove('show');

                }
            );



        /*
        |--------------------------------------------------------------------------
        | SELECT ALL STUDENTS
        |--------------------------------------------------------------------------
        */

        const selectAll =
            document.getElementById(
                'selectAllStudents'
            );


        selectAll.addEventListener(
            'change',
            function() {

                document
                    .querySelectorAll(
                        '.student-checkbox'
                    )
                    .forEach(
                        function(checkbox) {

                            checkbox.checked =
                                selectAll.checked;

                        }
                    );

            }
        );



        /*
        |--------------------------------------------------------------------------
        | AJAX ADD ATTENDANCE
        |--------------------------------------------------------------------------
        */

        $('#addAttendanceForm').on(
            'submit',
            function(event) {

                event.preventDefault();


                const studentIds = [];


                document
                    .querySelectorAll(
                        '.student-checkbox:checked'
                    )
                    .forEach(
                        function(checkbox) {

                            studentIds.push(
                                checkbox.value
                            );

                        }
                    );


                $.ajax({

                    url: "{{ route('attendance.store') }}",

                    type: 'POST',

                    data: {

                        student_ids: studentIds,

                        attendance_date: $('input[name="attendance_date"]')
                            .val(),

                        status: $('select[name="status"]')
                            .val()

                    },


                    success: function(response) {

                        addModal.classList.remove(
                            'show'
                        );


                        document
                            .getElementById(
                                'addAttendanceForm'
                            )
                            .reset();


                        selectAll.checked = false;


                        table.ajax.reload(
                            null,
                            false
                        );


                        showSuccessMessage(
                            response.message
                        );

                    },


                    // error: function (xhr) {

                    //     if (xhr.status === 422) {

                    //         let errors =
                    //             xhr.responseJSON.errors;


                    //         let message =
                    //             'Please check the entered data.';


                    //         if (errors.student_ids) {

                    //             message =
                    //                 errors.student_ids[0];

                    //         }
                    //         else if (
                    //             errors.attendance_date
                    //         ) {

                    //             message =
                    //                 errors.attendance_date[0];

                    //         }
                    //         else if (errors.status) {

                    //             message =
                    //                 errors.status[0];

                    //         }


                    //         alert(message);

                    //     }
                    //     else {

                    //         alert(
                    //             'Something went wrong while saving attendance.'
                    //         );

                    //     }

                    // }

                });

            }
        );

        const editModal =
            document.getElementById(
                'editAttendanceModal'
            );


        $('#attendanceTable').on(
            'click',
            '.edit-attendance-btn',
            function() {


                const button = this;


                /*
                | Form URL
                */

                document
                    .getElementById(
                        'editAttendanceForm'
                    )
                    .action =
                    button.dataset.updateUrl;


                /*
                | Student
                */

                document
                    .getElementById(
                        'edit_student_id'
                    )
                    .value =
                    button.dataset.studentId;


                /*
                | Date
                */

                document
                    .getElementById(
                        'edit_attendance_date'
                    )
                    .value =
                    button.dataset.date;


                /*
                | Status
                */

                document
                    .getElementById(
                        'edit_status'
                    )
                    .value =
                    button.dataset.status;


                /*
                | Open Modal
                */

                editModal.classList.add(
                    'show'
                );

            }
        );



        /*
        |--------------------------------------------------------------------------
        | CLOSE EDIT MODAL
        |--------------------------------------------------------------------------
        */

        document
            .getElementById('closeEditModal')
            .addEventListener(
                'click',
                function() {

                    editModal.classList.remove(
                        'show'
                    );

                }
            );


        document
            .getElementById('cancelEditModal')
            .addEventListener(
                'click',
                function() {

                    editModal.classList.remove(
                        'show'
                    );

                }
            );



        /*
        |--------------------------------------------------------------------------
        | AJAX UPDATE ATTENDANCE
        |--------------------------------------------------------------------------
        */

        $('#editAttendanceForm').on(
            'submit',
            function(event) {

                event.preventDefault();


                const url =
                    this.action;


                $.ajax({

                    url: url,

                    type: 'PUT',

                    data: {

                        student_id: $('#edit_student_id')
                            .val(),

                        attendance_date: $('#edit_attendance_date')
                            .val(),

                        status: $('#edit_status')
                            .val()

                    },


                    success: function(response) {

                        editModal.classList.remove(
                            'show'
                        );


                        table.ajax.reload(
                            null,
                            false
                        );


                        showSuccessMessage(
                            response.message
                        );

                    },


                    error: function(xhr) {

                        if (xhr.status === 422) {

                            let errors =
                                xhr.responseJSON.errors;


                            let message =
                                'Please check the entered data.';


                            if (errors.student_id) {

                                message =
                                    errors.student_id[0];

                            } else if (
                                errors.attendance_date
                            ) {

                                message =
                                    errors.attendance_date[0];

                            } else if (errors.status) {

                                message =
                                    errors.status[0];

                            }


                            alert(message);

                        } else {

                            alert(
                                'Something went wrong while updating attendance.'
                            );

                        }

                    }

                });

            }
        );



        /*
        |--------------------------------------------------------------------------
        | DELETE ATTENDANCE
        |--------------------------------------------------------------------------
        */

        const deleteModal =
            document.getElementById(
                'deleteAttendanceModal'
            );


        const deleteName =
            document.getElementById(
                'deleteAttendanceName'
            );


        let deleteUrl = '';



        /*
        |--------------------------------------------------------------------------
        | OPEN DELETE MODAL
        |--------------------------------------------------------------------------
        */

        $('#attendanceTable').on(
            'click',
            '.delete-attendance-btn',
            function() {


                deleteUrl =
                    this.dataset.url;


                deleteName.textContent =
                    this.dataset.name;


                deleteModal.classList.add(
                    'show'
                );

            }
        );



        /*
        |--------------------------------------------------------------------------
        | CANCEL DELETE
        |--------------------------------------------------------------------------
        */

        document
            .getElementById('cancelDeleteModal')
            .addEventListener(
                'click',
                function() {

                    deleteModal.classList.remove(
                        'show'
                    );

                }
            );



        /*
        |--------------------------------------------------------------------------
        | AJAX DELETE
        |--------------------------------------------------------------------------
        */

        $('#deleteAttendanceForm').on(
            'submit',
            function(event) {

                event.preventDefault();


                $.ajax({

                    url: deleteUrl,

                    type: 'DELETE',


                    success: function(response) {

                        deleteModal.classList.remove(
                            'show'
                        );


                        table.ajax.reload(
                            null,
                            false
                        );


                        showSuccessMessage(
                            response.message
                        );

                    },


                    error: function() {

                        alert(
                            'Something went wrong while deleting attendance.'
                        );

                    }

                });

            }
        );



        /*
        |--------------------------------------------------------------------------
        | CLOSE MODALS OUTSIDE CLICK
        |--------------------------------------------------------------------------
        */

        window.addEventListener(
            'click',
            function(event) {


                if (
                    event.target === addModal
                ) {

                    addModal.classList.remove(
                        'show'
                    );

                }


                if (
                    event.target === editModal
                ) {

                    editModal.classList.remove(
                        'show'
                    );

                }


                if (
                    event.target === deleteModal
                ) {

                    deleteModal.classList.remove(
                        'show'
                    );

                }

            }
        );



        /*
        |--------------------------------------------------------------------------
        | SUCCESS MESSAGE
        |--------------------------------------------------------------------------
        */

        function showSuccessMessage(message) {
            let messageBox =
                document.getElementById(
                    'ajaxSuccessMessage'
                );


            if (!messageBox) {

                messageBox =
                    document.createElement(
                        'div'
                    );


                messageBox.id =
                    'ajaxSuccessMessage';


                messageBox.className =
                    'alert-success';


                document
                    .querySelector(
                        '.page-header'
                    )
                    .after(messageBox);

            }


            messageBox.textContent =
                message;


            messageBox.style.display =
                'block';


            setTimeout(
                function() {

                    messageBox.style.display =
                        'none';

                },
                3000
            );
        }

    });
</script>



<!--===
     ATTENDANCE CSS=== -->

<style>
    .attendance-present {

        display: inline-block;

        padding: 5px 12px;

        border-radius: 20px;

        font-size: 13px;

        font-weight: 600;

        background: #e8f7ee;

        color: #198754;

    }


    .attendance-absent {

        display: inline-block;

        padding: 5px 12px;

        border-radius: 20px;

        font-size: 13px;

        font-weight: 600;

        background: #fdecec;

        color: #dc3545;

    }


    .student-select-header {

        margin-bottom: 10px;

        padding: 10px;

        background: #f5f7fa;

        border-radius: 6px;

    }


    .student-select-header label {

        font-weight: 600;

        cursor: pointer;

    }


    .student-list {

        max-height: 220px;

        overflow-y: auto;

        border: 1px solid #ddd;

        border-radius: 6px;

        padding: 8px;

        margin-bottom: 20px;

    }


    .student-item {

        display: flex;

        align-items: center;

        gap: 10px;

        padding: 9px 10px;

        border-bottom: 1px solid #eee;

        cursor: pointer;

    }


    .student-item:last-child {

        border-bottom: none;

    }


    .student-item:hover {

        background: #f8f9fa;

    }


    .student-item input {

        width: 16px;

        height: 16px;

    }
</style>

@endsection