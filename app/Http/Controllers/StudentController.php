<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use App\Http\Resources\StudentCollection;
use App\Http\Resources\StudentResource;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();
        return (new StudentCollection($students))
            ->response()
            ->header("Content-Type", "application/vnd.api+json");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->has('data.attributes')) {
            $validated = $request->validate([
                'data.type' => 'required|in:student',
                'data.attributes.name' => 'required|string|max:255',
                'data.attributes.email' => 'required|string|email|max:255|unique:students,email',
                'data.attributes.age' => 'required|integer|min:0',
            ]);
            $data = $validated['data']['attributes'];
        } else {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:students,email',
                'age' => 'required|integer|min:0',
            ]);
        }

        $student = Student::create($data);

        return (new StudentResource($student))
            ->response()
            ->setStatusCode(201)
            ->header("Content-Type", "application/vnd.api+json")
            ->header("Location", url("api/students/".$student->id));
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        return new StudentResource($student);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        if ($request->has('data.attributes')) {
            $validated = $request->validate([
                'data.type' => 'required|in:student',
                'data.attributes.name' => 'sometimes|required|string|max:255',
                'data.attributes.email' => 'sometimes|required|string|email|max:255|unique:students,email,'.$student->id,
                'data.attributes.age' => 'sometimes|required|integer|min:0',
            ]);
            $data = $validated['data']['attributes'];
        } else {
            $data = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'email' => 'sometimes|required|string|email|max:255|unique:students,email,'.$student->id,
                'age' => 'sometimes|required|integer|min:0',
            ]);
        }

        $student->update($data);

        return new StudentResource($student);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return response()->noContent();
    }
}
