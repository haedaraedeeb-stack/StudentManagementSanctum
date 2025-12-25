@extends('layout.app')

@section('title', 'Show Student Data')


<link rel="stylesheet" href="{{ asset('css/studentcss/show.css') }}">


@section('header')
    <h2 class="page-title">Student Details</h2>
@endsection

@section('content')

<div class="student-card">
    <div class="info-section">
        <h3>Student Info</h3>
        <p><span class="label">Name:</span> {{ $student->name }}</p>
        <p><span class="label">Email:</span> {{ $student->email }}</p>
        <p><span class="label">Phone:</span> {{ $student->phonenumber }}</p>
        <p><span class="label">Age:</span> {{ $student->age }}</p>
    </div>

    <div class="card-section">
        <h3>Student Card</h3>
        @if ($student->studentcard)
            <p><span class="label">Card Number:</span> {{ $student->studentcard->card_number }}</p>
            <p><span class="label">Issue Date:</span> {{ $student->studentcard->issue_date }}</p>
        @else
            <p>No card yet.</p>
            <a href="{{ route('studentcards.create', $student->id) }}" class="btn-create">Create Card</a>
        @endif
    </div>

    <div class="btn-wrapper">
        <a href="{{ route('students.index') }}" class="btn-back">Back</a>
    </div>
</div>

@endsection

{{-- @extends('layout.app')
@section('title', 'ShowStudentData')

<link rel="stylesheet" href="{{ asset('css/studentcss/show.css') }}">

@section('header')
    <h2>Student Data</h2>
@endsection

@section('content')

    <p><strong>Name:</strong> {{ $student->name }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Phone Number:</strong> {{ $student->phonenumber }}</p>
    <p><strong>Age:</strong> {{ $student->age }}</p>

    <hr>

    <h3>Student Card</h3>

    @if ($student->studentcard)
        <p><strong>Card Number:</strong> {{ $student->studentcard->card_number }}</p>
        <p><strong>Issue Date:</strong> {{ $student->studentcard->issue_date }}</p>
    @else
        <p>No card yet.</p>
        <a href="{{ route('studentcards.create', $student->id) }}">Create Card</a>
    @endif

    <br><br>
    <a href="{{ route('students.index') }}"><button type="button">Back</button></a>

@endsection --}}
