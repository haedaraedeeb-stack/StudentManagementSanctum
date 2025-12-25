@extends('layout.app')
@section('title', 'StudentCard Page')
@section('header')
    <h2 class="page-title">The StudentCard Page</h2>
@endsection
@section('content')
    <a href="{{ route('studentcards.create') }}" class="btn-primary">Create New Card</a>
    <a href="{{ route('students.index') }}" style="float: right;" class="btn-primary">Back to Student Page</a>
    <table class="table">
        <thead>
            <tr>
                <th>Card-Number</th>
                <th>Issue-Date</th>
                <th>Student-Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($studentcards as $card)
                <tr>
                    <td>{{ $card->card_number }}</td>
                    <td>{{ $card->issue_date }}</td>
                    @if ($card->student)
                        <td>{{ $card->student->name }}</td>
                    @else
                        <td>No Student</td>
                    @endif

                    <td class="action-buttons">
                        <a href="{{ route('studentcards.show', $card->id) }}" class="btn-view">Show</a>
                        <a href="{{ route('studentcards.edit', $card->id) }}" class="btn-edit">Update</a>
                        <form action="{{ route('studentcards.destroy', $card->id) }}" method="POST" class="inline-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
<link rel="stylesheet" href="{{ asset('css/studentcardscss/index.css') }}">
