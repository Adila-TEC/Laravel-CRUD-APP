<?php

namespace App\Http\Controllers;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class TeacherController extends Controller
{
    public function index(Request $request){
        $teachers = Teacher::when($request->search,function ($query) use ($request) {
            $query->whereAny([
                'name',
                'age',
                'email',
                'date_of_birth',
                'gender',
                'score'
            ],'ilike','%'.$request->search.'%');
        })->paginate(10);
        return view('teachers.index',compact('teachers'));
    }
    public function store(Request $request){

        $request->validate([
            'name'=>'required|string|max:255',
            'age'=>'required|integer|min:1|max:100',
            'email'=>'required|email|unique:teachers,email',
            'date_of_birth'=>'required|date',
            'gender'=>'required|in:male,female',
            'score'=>'required|integer|min:0|max:100'
        ], 
        [//you can add custom error messages here
            'name.required'=>'Please write teachers name',
            'age.max'=>'Teachers age should not be greater than 100',]); 
            
        $teachers = new Teacher();
        $teachers->name = $request->name;
        $teachers->age = $request->age;
        $teachers->email = $request->email;
        $teachers->date_of_birth = $request->date_of_birth;
        $teachers->gender = $request->gender;
        $teachers->score = $request->score;
        $teachers->save();
        return redirect('teachers');
    } 
    public function edit($id){
        $teacher = Teacher::findOrFail($id);
        return view('teachers.edit',compact('teacher'));
    }
        public function update($id, Request $request){
        $teacher = Teacher::findOrFail($id);
        $teacher->name = $request->name;
        $teacher->age = $request->age;
        $teacher->email = $request->email;
        $teacher->date_of_birth = $request->date_of_birth;
        $teacher->gender = $request->gender;
        $teacher->score = $request->score;
        $teacher->update();
        return redirect('teachers');
    }
    public function destroy(Request $request,$id){
        $teacher = Teacher::findOrFail($id)->delete();
        return redirect('teachers');
    }        

                       
    public function addData(){
        $item = new Teacher(); // create variable assign to new model name
        $item->name='christina';
        $item->email='christina21@gmail.com';
        $item->age=24;
        $item->date_of_birth='2001-12-14';
        $item->gender='female';
        $item->save();

        return 'added succesfully';

    }
       
    public function getData(){

        // $item = Teacher::where('age','>',18)->orwhere('score','>=',50)->select('id','age','gender','score')->get();
        // return $item;

        // $items = Teacher::where('score','>=',50)
        // ->where(function($query){
        //     $query->where('age','<',25)
        //     ->orwhere('age','>',35);           
        // })
        // ->get();
        // return $items;

        // $item = Teacher::whereNotBetween('age',[25,35])->get();
        // return $item;

        // 
        // $item = Teacher::where('age',25)->orWhere('score',25)->get();
        // return $item;

        // $item = Teacher::whereAny(['score','age'],'=',25)->get();
        // return $item;

        // $item = Teacher::where('score',25)->where('age',25)->where('id',25)->get();
        // return $item;
        // $item = Teacher::whereAll(['score','age','id'],'=',25)->get();
        // return $item;

        //$item = Teacher::all();
        //$item = Teacher::onlyTrashed()->get();
        //$item = Teacher::withTrashed()->get();
        //$item = Teacher::withTrashed()->find(5)->restore();
        //$item = Teacher::find(5);
        return $item;
          }


    public function updateData(){
        $item=Teacher::find(25);
        // $item->score=25;
        // $item->age=25;
        $item->date_of_birth='2000-09-19';
        $item->update();

        return 'updated successfully';
    }
    public function deleteData(){
        //Teacher::findOrFail(5)->delete();
        Teacher::withTrashed()->find(5)->forceDelete();

        return 'delete successfully';
    }     

    // public function addData(){
    //     DB::table('teachers')->insert([//inside insert add array with key and value
    //         'name'=>'christina',
    //         'email'=>'christina21@gmail.com',
    //         'age'=>24,
    //         'date_of_birth'=>'2001-12-14',
    //         'gender'=>'female'
    //     ]);

    //     return 'Added Successfully';
    // }
    // public function multiData(){
    //     DB::table('teachers')->insert([
    //         [
    //             'name'=>'emanuel sanga',
    //             'email'=>'sivonike@gmail.com',
    //             'age'=>26,
    //             'date_of_birth'=>'2000-01-22',
    //             'gender'=>'male'
    //         ],
    //         [
    //             'name' => 'nidal lambi',
    //             'email'=>'nidal@gmail.com',
    //             'age'=>20,
    //             'date_of_birth'=>'2005-08-21',
    //             'gender'=>'male'
    //         ],
    //         [
    //             'name' => 'abdul mwanga',
    //             'email'=>'mwanga@gmail.com',
    //             'age'=>23,
    //             'date_of_birth'=>'2002-07-11',
    //             'gender'=>'male'
    //         ]
    //         ]);
    //         return 'Added Successfully';
    // }
    // public function getData(){
    //     $item=DB::table('teachers')->avg('score');

    //     return $item;
    // }
    // public function updateData(){
    //     DB::table('teachers')->where('id',1)->update([
    //         'name'=>'neema shabani',
    //         'email'=>'neemashabani@gmail.com'
    //     ]);
    //     return 'Updated successfully';
    // } 
    // public function deleteData(){
    //     DB::table('teachers')->where('id',4)->delete();

    //     return 'Deleted Successfully';
    // }

    public function queryScope(){
        $item = Teacher::male()->get();
        return $item;
    }

     public function secondQuery(){
        $item = Teacher::female(33)->get();
        return $item;
    }
}
