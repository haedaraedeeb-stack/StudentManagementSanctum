@extends('layout.app')
@section('title', 'UpdateCard Page')
@section('header')
    <h2 class="page-title">Update Card</h2>
@endsection
@section('content')
    <form action="{{ route('studentcards.update', $studentcard->id) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="hidden" name="student_id" value="{{ $studentcard->student_id }}">

        <div class="form-group">
            <label for="card_number">Card-Number:</label>
            <input type="number" id="card_number" name="card_number" value="{{ $studentcard->card_number }}">
        </div>
        <div class="form-group">
            <label for="issue_date">Issue-Date:</label>
            <input type="date" id="issue_date" name="issue_date" value="{{ $studentcard->issue_date }}">
        </div>
        <button type="submit" class="btn-primary btn-lg">Update</button>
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
<link rel="stylesheet" href="{{ asset('css/studentcardscss/edit.css') }}">
