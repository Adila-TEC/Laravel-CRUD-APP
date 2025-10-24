<?php

namespace App\Http\Controllers;
use App\Models\Guardian;

use Illuminate\Http\Request;

class GuardianController extends Controller
{
    public function index()
    {
        return Guardian::all();
    }
    public function add()
    {
        $item= new Guardian();
        $item->name = 'Guardian name';
        $item->date_of_birth = '2005-08-21';
        $item->gender = 'm';
        $item -> save();

        return "added Successfully";
    }
    public function addSecond()
    {
        $item= new Guardian();
        $item->name = 'Guardian2 name';
        $item->date_of_birth = '2000-07-01';        
        $item -> save();

        return "added Successfully";
    }
    public function show($id)
    {
        $item= Guardian::findOrFail($id);
        return view('guardian',compact('item'));
        //return $item; //This sends the data back as JSON
        //return "Teacher name: " . $item->name;//this return string with name
 
    }
     public function update($id)
    {
        $item = Guardian::findOrFail($id);
        $item->name = 'hamis hasan';
        $item -> update();
        return 'updated succesfully';
 
    }
    public function delete($id)
    {
        $item = Guardian::findOrFail($id);        
        $item -> delete();
        return 'deleted succesfully';
 
    }

}
