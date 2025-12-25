@extends('layout.app')
@section('title', 'StudentCard Page')
@section('header')
    <h2 class="page-title">StudentCard Page</h2>
@endsection

@section('content')
    <div class="card-details">
        <p><strong>Card-Number:</strong> {{ $studentcard->card_number }}</p>
        <p><strong>Issue-Date:</strong> {{ $studentcard->issue_date }}</p>

        @if($studentcard->student)
            <p><strong>Student-Id:</strong> {{ $studentcard->student->name }}</p>
        @else
            <p><strong>Student-Id:</strong> No Student Assigned</p>
        @endif

        <br><br>

        <a href="{{ route('studentcards.index') }}" class="btn-primary">Back</a>
    </div>
@endsection

<link rel="stylesheet" href="{{ asset('css/studentcardscss/show.css') }}">


