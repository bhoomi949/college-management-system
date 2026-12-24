@extends('layouts.app')

@section('title', 'Add Student')
@section('page-title', 'Add Student')

@section('content')

<div class="page-header">
    <div>
        <h1>Add Student</h1>
        <p>Create a new student record</p>
    </div>

    <a href="{{ route('students.index') }}" class="btn btn-secondary">
        ← Back
    </a>
</div>


<div class="form-card">

<form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
        @csrf


        <!-- Student Code -->
        <div class="form-row">

        <!-- Student Photo -->
            <div class="form-group">

                <label>Student Photo</label>

                <input
                    type="file"
                    name="photo"
                    accept="image/jpeg,image/png,image/jpg,image/webp"
                >

                @error('photo')
                    <small class="error-text">{{ $message }}</small>
                @enderror

            </div>

            <div class="form-group">

                <label>Student Code</label>

                <input
                    type="text"
                    name="student_code"
                    value="{{ old('student_code') }}"
                    placeholder="Example: STU001"
                    required>

                @error('student_code')
                    <small class="error-text">{{ $message }}</small>
                @enderror

            </div>

            <!-- First Name -->
            <div class="form-group">

                <label>First Name</label>

                <input
                    type="text"
                    name="first_name"
                    value="{{ old('first_name') }}"
                    placeholder="Enter first name"
                    required>

                @error('first_name')
                    <small class="error-text">{{ $message }}</small>
                @enderror

            </div>
        </div>


        <!-- Last Name + Email -->
        <div class="form-row">

            <div class="form-group">

                <label>Last Name</label>

                <input
                    type="text"
                    name="last_name"
                    value="{{ old('last_name') }}"
                    placeholder="Enter last name">

                @error('last_name')
                    <small class="error-text">{{ $message }}</small>
                @enderror

            </div>


            <div class="form-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="example@gmail.com"
                    required>

                @error('email')
                    <small class="error-text">{{ $message }}</small>
                @enderror

            </div>

        </div>


        <!-- Phone + DOB -->
        <div class="form-row">

            <div class="form-group">

                <label>Phone</label>

                <input
                    type="text"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="Enter phone number"
                >

                @error('phone')
                    <small class="error-text">{{ $message }}</small>
                @enderror

            </div>


            <div class="form-group">

                <label>Date of Birth</label>

                <input
                    type="date"
                    name="date_of_birth"
                    value="{{ old('date_of_birth') }}"
                >

                @error('date_of_birth')
                    <small class="error-text">{{ $message }}</small>
                @enderror

            </div>

        </div>


        <!-- Gender + Course -->
        <div class="form-row">

            <!-- Gender -->
            <div class="form-group">

                <label>Gender</label>

                <select name="gender">

                    <option value="">Select Gender</option>

                    <option value="Male"
                        {{ old('gender') == 'Male' ? 'selected' : '' }}>
                        Male
                    </option>

                    <option value="Female"
                        {{ old('gender') == 'Female' ? 'selected' : '' }}>
                        Female
                    </option>

                    <option value="Other"
                        {{ old('gender') == 'Other' ? 'selected' : '' }}>
                        Other
                    </option>

                </select>

                @error('gender')
                    <small class="error-text">{{ $message }}</small>
                @enderror

            </div>


            <!-- COURSE DROPDOWN -->
            <div class="form-group">

                <label>Course</label>

                <select name="course_id">

                    <option value="">Select Course</option>

                    @foreach($courses as $course)

                        <option
                            value="{{ $course->id }}"
                            {{ old('course_id') == $course->id ? 'selected' : '' }}>
                            {{ $course->course_code }}
                            - {{ $course->course_name }}
                        </option>

                    @endforeach

                </select>

                @error('course_id')
                    <small class="error-text">{{ $message }}</small>
                @enderror

            </div>

        </div>


        <!-- Semester + Admission Date -->
        <div class="form-row">

            <div class="form-group">

                <label>Semester</label>

                <select name="semester">

                    <option value="">Select Semester</option>

                    @for($i = 1; $i <= 8; $i++)

                        <option
                            value="Semester {{ $i }}"
                            {{ old('semester') == "Semester $i" ? 'selected' : '' }}>
                            Semester {{ $i }}
                        </option>

                    @endfor

                </select>

                @error('semester')
                    <small class="error-text">{{ $message }}</small>
                @enderror

            </div>


            <div class="form-group">

                <label>Admission Date</label>

                <input
                    type="date"
                    name="admission_date"
                    value="{{ old('admission_date') }}">

                @error('admission_date')
                    <small class="error-text">{{ $message }}</small>
                @enderror

            </div>

        </div>


        <!-- Address -->
        <div class="form-group">

            <label>Address</label>

            <textarea
                name="address"
                rows="4"
                placeholder="Enter student address">{{ old('address') }}</textarea>

            @error('address')
                <small class="error-text">{{ $message }}</small>
            @enderror

        </div>


        <!-- Buttons -->
        <div class="form-actions">

            <a
                href="{{ route('students.index') }}"
                class="btn btn-secondary"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="btn btn-primary"
            >
                Save Student
            </button>

        </div>

    </form>

</div>

@endsection