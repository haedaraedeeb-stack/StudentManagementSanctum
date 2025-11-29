<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
//use Illuminate\Routing\Controllers\HasMiddleware;
// use Illuminate\Routing\Controllers\Middleware;

class StudentController extends Controller
{
    public function __construct()
    {
        return $this->middleware('auth:sanctum')->except(['index' , 'show']);
    }
    // /**
    //  * Display a listing of the resource.
    //  */
    public function index()
    {
        $students = Student::select('name' , 'email' , 'phonenumber' , 'age')->get();
        return response()->json($students , 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentRequest $request)
    {

$data = $request->validated();
        $student = $request->user()->students()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phonenumber' => $data['phonenumber'],
            'age' => $data['age']
        ]);
        return response()->json([
            'message' => 'Student Added Successfully',
            'data' => $student] , 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        return response()->json([
            'message' => 'Student Is Founded',
            'data' => $student , ] ,
        200
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Student $student , UpdateStudentRequest $request )
    {
       $this->authorize('modify', $student);
        $data = $request->validated();
        $student->update($data);
        return response()->json([
        'message' => 'Student Updated Successfully',
        'data' => $student
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $this->authorize('delete', $student);
        $student->delete();
        return response()->json(null ,204);

    }
}
