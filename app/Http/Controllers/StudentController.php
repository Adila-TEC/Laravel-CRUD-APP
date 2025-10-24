<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;


class StudentController extends Controller
{
    protected $name;
    protected $age;
    public function __construct(){
        $this->name='My name';
        $this->age=20;

    }
    public function index(Request $request)
    {
        $students = Student::when($request->search,function ($query) use ($request) {
            $query->whereAny([
                'name',
                'age',
                'email',
                'date_of_birth',
                'gender',
                'score'
            ],'ilike','%'.$request->search.'%');
        })->paginate(15);
        return view('students.index',compact('students'));
        }
   
    public function store(Request $request){

        $request->validate([
            'name'=>'required|string|max:255',
            'age'=>'required|integer|min:1|max:100',
            'email'=>'required|email|unique:students,email',
            'date_of_birth'=>'required|date',
            'gender'=>'required|in:m,f',
            'score'=>'required|integer|min:0|max:100'
        ],
        [//you can add custom error messages here
            'name.required'=>'Please write student name',
            'age.max'=>'Age should not be greater than 100',]);

        $student = new Student();
        $student->name = $request->name;
        $student->age = $request->age;
        $student->email = $request->email;
        $student->date_of_birth = $request->date_of_birth;
        $student->gender = $request->gender;
        $student->score = $request->score;
        $student->save();
        return redirect('students');
        
    }
    public function edit($id){
        $student = Student::findOrFail($id);
        return view('students.edit',compact('student'));
    }
    public function update(Request $request, $id){
        $student = Student::findOrFail($id);
        $student->name = $request->name;
        $student->age = $request->age;
        $student->email = $request->email;
        $student->date_of_birth = $request->date_of_birth;
        $student->gender = $request->gender;
        $student->score = $request->score;
        $student->update();
        return redirect('students');
    }
    public function destroy(Request $request,$id){
        $student = Student::findOrFail($id)->delete();
        return redirect('students');
    }

    // public function aboutUs($name,$id)
    // {
    //     //return 'my name is '.$name.' and my id is '.$id;
    //     return view('structure',compact('id','name'));

    //$name = $this->privateFunction();
        // return $this->name;
        // return $this->age;
        // return $name;
        // return 'hello from controllers';
    // }
    // private function privateFunction(){
    //     return 'hello private';
    // }
}
