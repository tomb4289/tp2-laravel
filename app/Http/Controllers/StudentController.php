<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\City;
use Illuminate\Support\Facades\Log;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('city')->paginate(20);
        $students->withPath('/students');
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $cities = City::all();
        return view('students.create', compact('cities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'phone_number' => 'required|string|regex:/^\(\d{3}\) \d{3}-\d{4}$/',
            'email' => 'required|email|unique:students,email',
            'date_of_birth' => 'required|date|before:today|before_or_equal:' . date('Y-m-d', strtotime('-18 years')),
            'city_id' => 'required|exists:cities,id'
        ], [
            'phone_number.regex' => trans('lang.validation_phone_format'),
            'date_of_birth.before_or_equal' => trans('lang.validation_age_requirement')
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')
            ->with('success', trans('lang.text_student_created'));
    }

    public function show(Student $student)
    {
        $student->load('city');
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $cities = City::all();
        return view('students.edit', compact('student', 'cities'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'phone_number' => 'required|string|regex:/^\(\d{3}\) \d{3}-\d{4}$/',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'date_of_birth' => 'required|date|before:today|before_or_equal:' . date('Y-m-d', strtotime('-18 years')),
            'city_id' => 'required|exists:cities,id'
        ], [
            'phone_number.regex' => trans('lang.validation_phone_format'),
            'date_of_birth.before_or_equal' => trans('lang.validation_age_requirement')
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
            ->with('success', trans('lang.text_student_updated'));
    }

    public function destroy(Student $student)
    {
        try {
            $studentInfo = [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'city' => $student->city->name
            ];

            $student->delete();

            Log::info('Student deleted successfully', $studentInfo);

            return redirect()->route('students.index')
                ->with('success', "'{$studentInfo['name']}' " . trans('lang.text_student_deleted'));
                
        } catch (\Exception $e) {
            Log::error('Failed to delete student', [
                'student_id' => $student->id,
                'error' => $e->getMessage()
            ]);

            return redirect()->route('students.index')
                ->with('error', trans('lang.success_delete_failed'));
        }
    }
}