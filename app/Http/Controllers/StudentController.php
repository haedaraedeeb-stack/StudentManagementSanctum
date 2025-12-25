<?php

namespace App\Http\Controllers;

use App\Models\Student;
//use Illuminate\Http\Request;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;


class StudentController extends Controller
{
    public function __construct(){
        $this->middleware('auth')->except(['index' , 'show']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::with('studentcard')->get();
        return view ('students.index' , compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentRequest $request)
    {
        $data = $request->validated();
        $student = Student::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phonenumber' => $data['phonenumber'],
            'age' => $data['age'],
        ]);
        if (!empty($data['card_number']) && !empty($data['issue_date'])) {
        $student->studentcard()->create([
            'card_number' => $data['card_number'],
            'issue_date' => $data['issue_date'],
        ]);
        }
        return redirect()->route('students.index')->with('Success','Student created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $student->load('studentcard');
        return view ('students.show' , compact("student"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student )
    {
        return view('students.edit' , compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStudentRequest $request, Student $student)
{
    $data = $request->validated();



    $student->update([
        'name' => $data['name'],
        'email' => $data['email'],
        'phonenumber' => $data['phonenumber'],
        'age' => $data['age'],
    ]);


    if ($request->card_number || $request->issue_date) {
        $student->studentcard()->updateOrCreate(
            [],
            [
                'card_number' => $data['card_number'],
                'issue_date' => $data['issue_date'],
            ]
        );
    }

    return redirect()->route('students.index')->with('success', 'Student updated successfully!');
}


    /**
     * Remove the specified resource from storage.
     */
public function destroy(Student $student)
{
    if($student->studentcard)
    {
        $student->studentcard->delete();
    }
        $student->delete();
    return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
}

}
