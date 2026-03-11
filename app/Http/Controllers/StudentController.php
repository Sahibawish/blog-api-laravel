<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    function show(){
        return "List of Student";
    }

    function add(){
        return "New Student added";
    }

    function delete(){
        return "Student deleted";
    }
    function list()
    {
        return Student::all();
    }

    function about($name){
        return $name;
    }

    function addStudent(Request $request)
    {
        $rules = array(
            'name' => 'required | min:3 | max:10',
            'email' => 'required|email',
            'phone' => 'required|numeric'
        );
        $validation = Validator::make($request->all(), $rules);
        if ($validation->fails()) {
            return  $validation->errors();
        }else{
            return ["result" => "Validation passed"];
        }


        $student = new Student;
        $student->name = $request->name;
        $student->email = $request->email;
        $student->phone = $request->phone;
        if ($student->save()) {
            return ["result" => "Student added successfully"];
        } else {
            return ["result" => "Failed to add student"];
        }
    }

    function updateStudent(Request $request)
    {
        $student = Student::find($request->id);
        $student->name = $request->name;
        $student->email = $request->email;
        $student->phone = $request->phone;
        if ($student->save()) {
            return ["result" => "Student updated successfully"];
        } else {
            return ["result" => "Failed to update student"];
        }
    }

    function deleteStudent($id)
    {
        $student = Student::destroy($id);
        if ($student) {
            return ["result" => "Student deleted successfully"];
        } else {
            return ["result" => "Failed to delete student"];
        }
    }

    function searchStudent($name)
    {
        return Student::where("name", "like", "%$name%")->get();
        if ($student) {
            return ["result" => $student];
        } else {
            return ["result" => "No records found"];
        }
    }
}
