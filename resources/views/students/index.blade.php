@extends('layout.app')
<link rel="stylesheet" href="{{ asset('css/studentcss/index.css') }}">
@section('title', 'Show Page')
@section('header')
    <h1> The Students Page</h1>
@endsection
@section('content')
    <a href="{{ route('students.create') }}"><button type="submit">Create New Student</button> </a>
    <a href="{{ route('studentcards.index') }}" style="float: right;"><button type="submit">See StudentsCards</button> </a>
    <table>
        <thead>
            <tr>
                <th>Nmae</th>
                <th>Email</th>
                <th>Age</th>
                <th>Phone-Number</th>
                <th>Card-Number</th>
                <th>Issue-Date</th>
                <th>Action</th>

            </tr>
        </thead>
        @foreach ($students as $student)
            <tr>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->age }}</td>
                <td>{{ $student->phonenumber }}</td>
                @if ($student->studentCard)
                    <td>{{ $student->studentCard->card_number }}</td>
                    <td>{{ $student->studentCard->issue_date }}</td>
                @else
                    <td colspan="2" style="text-align: center;">
                        No card yet —
                        <a href="{{ route('studentcards.create', $student->id) }}">
                            Create Card
                        </a>
                    </td>
                @endif
                @auth
                    @if (auth()->user()->role === 'admin')
                        <td>
                            <a href="{{ route('students.show', $student->id) }}"><button type="button">Show</button></a>
                            <a href="{{ route('students.edit', $student->id) }}"><button type="button">Edit</button></a>

                            <form action="{{ route('students.destroy', $student->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>

                </tr>
            @endif
        @endauth
        @endforeach
    </table>
@endsection
