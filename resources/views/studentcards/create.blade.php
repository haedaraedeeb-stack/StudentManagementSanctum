@extends('layout.app')
@section('title', 'Create Card Page')
@section('header')
    <h2 class="page-title">Create New Card</h2>
@endsection
@section('content')
    <form action="{{ route('studentcards.store') }}" method="POST">
        @csrf
        @if (isset($student))
            <input type="hidden" name="student_id" value="{{ $student->id }}">
            <p>Creating card for: {{ $student->name }}</p>
        @else
            <div class="form-group">
                <label>Select Student</label>
                <select name="student_id" class="form-control">
                    @foreach ($students as $st)
                        <option value="{{ $st->id }}">{{ $st->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="form-group">
            <label for="card_number">Card-Number</label>
            <input type="text" id="card_number" name="card_number" placeholder="Enter your Card-Number"
                value="{{ old('card_number') }}">
        </div>
        <div class="form-group">
            <label for="issue_date">Issue-Date</label>
            <input type="date" id="issue_date" name="issue_date" placeholder="Enter your Issue-Date"
                value="{{ old('issue_date') }}">
        </div>
        <button type="submit" class="btn-primary">Send</button>
    </form>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
@endsection
<link rel="stylesheet" href="{{ asset('css/studentcardscss/create.css') }}">
