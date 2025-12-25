@extends('layout.app')
<link rel="stylesheet" href="{{ asset('css/studentcss/create.css') }}">
@section('title', 'Create New Student')
@section('header')

    <h2>Create New Student</h2>
@endsection

@section('content')
    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" placeholder="E-nter your name" value="{{ old('name') }}">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="E-nter your email" value="{{ old('email') }}">
        <label for="phonenumber">Phone-number</label>
        <input type="text" id="phonenumber" name="phonenumber" placeholder="E-nter your phonenumber"
            value="{{ old('phonenumber') }}">
        <label for="age">Age:</label>
        <input type="number" id="age" name="age" placeholder="E-nter your age" value="{{ old('age') }}">
        <label for="card_number">Card-Number</label>
        <input typr="number" id="card_number" name="card_number" placeholder="E-nter your card_number"
            value="{{ old('card_number') }}">
        <label for="issue_date">Issue-Date</label>
        <input type="date" id="issue_date" name="issue_date" placeholder="E-nter your issue_date"
            value="{{ old('issue_date') }}">
        <button type="submit">Send</button>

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
