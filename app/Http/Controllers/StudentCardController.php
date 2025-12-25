<?php

namespace App\Http\Controllers;

use App\Models\StudentCard;
use App\Models\Student;
use Illuminate\Http\Request;
use App\Http\Requests\StoreStudentCardRequest;
use App\Http\Requests\UpdateStudentCardRequest;

class StudentCardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $studentcards = StudentCard::with('student')->get();
        return view('studentcards.index' , compact('studentcards'));
    }

    /**
     * Show the form for creating a new resource.
     */
   public function create($id = null)
{
    $student = null;
    if ($id) {
        $student = Student::findOrFail($id);
    }
    $students = Student::all();
    return view('studentcards.create', compact('student', 'students'));
}


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentCardRequest $request)
    {
        $data = $request->validated();
        $studentCard = StudentCard::create($data);
        return redirect()->route('studentcards.index')->with('Success' , 'Added Card Successfuky');

    }

    /**
     * Display the specified resource.
     */
    public function show(StudentCard $studentcard )
    {
        $studentcard->load('student');
        return view ('studentcards.show' , compact('studentcard'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StudentCard $studentcard)
    {
        return view('studentcards.edit' , compact('studentcard'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStudentCardRequest $request, StudentCard $studentcard)
    {
    $data = $request->validated();
    $studentcard->update($data);

    return redirect()->route('studentcards.index')->with('success', 'Student card updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StudentCard $studentcard)
    {
        $studentcard->delete();
        return redirect()->route('studentcards.index')->with('success', 'Student deleted successfully!');
    }

}
