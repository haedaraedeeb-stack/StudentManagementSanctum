@extends('layout.app')
<link rel="stylesheet" href="{{ asset('css/studentcss/edit.css') }}">
@section('title', 'Edit Data')
@section('header')
    <h1>Edit Page</h1>
@endsection

@section('content')
    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value ="{{ $student->name }}">
        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" value ="{{ $student->email }}">
        <label for="phonenumber">Phone-Number:</label>
        <input type="text" id="phonenumber" name="phonenumber" value ="{{ $student->phonenumber }}">
        <label for="age">Age:</label>
        <input type="number" id="age" name="age" value ="{{ $student->age }}">
        @if ($student->studentcard)
            <label for="card_number">Card-Number:</label>
            <input type="number" id="card_number" name="card_number" value ="{{ $student->studentcard->card_number }}">
            <label for="issue_date">Issue-Date:</label>
            <input type="date" id="issue_date" name="issue_date" value ="{{ $student->studentcard->issue_date }}">
        @endif
        <button type="submit">Update</button>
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
