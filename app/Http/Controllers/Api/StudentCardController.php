<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StudentCard;
use App\Http\Requests\StoreStudentCardRequest;
use App\Http\Requests\UpdateStudentCardRequest;

class StudentCardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $studentcards = StudentCard::select('card_number' , 'issue_date' , 'student_id')->get();
        return response()->json($studentcards , 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentCardRequest $request)
    {
        $data = $request->validated();
        $student_card = StudentCard::create([
            'card_number' => $data['card_number'],
            'issue_date' => $data['issue_date'],
            'student_id' => $data['student_id']
        ]);
        return response()->json([
            'message' => 'StudentCard Added Successfully',
            'data' => $student_card ,] , 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(StudentCard $student_card)
    {
        return response()->json([
            'message' => 'Student Is Founded',
            'data' => $student_card , ] ,
        200
        );
    }
    /**
     * Update the specified resource in storage.
     */

    public function update(StudentCard $student_card , UpdateStudentCardRequest $request)
    {
        $data = $request->validated();
        $student_card->update($data);
        return response()->json([
            'message' => 'StudentCard Updated Successfully',
            'data' => $student_card
            ] , 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StudentCard $student_card )
    {
        $student_card->delete();
        return response()->json(null ,204);
    }
}
