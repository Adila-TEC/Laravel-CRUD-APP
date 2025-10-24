@extends('layouts.app')

@section('styles')
<style>
    table{
        width: 100%;
        border-collapse: collapse;
    }
    table,th,td{
        border: 1px solid black;
    }
    th,td{
        padding: 10px;
        text-align: left;
    }
    th{
        background-color: #005bb5;
        color: white;
    }
    tr:nth-child(even){
        background-color: #f2f2f2;
    }
    tr:hover{
        background-color: #f5f5f5;
    }
    h2{
        color: #005bb5;
        text-align: center;
    }
    .search{
        display: flex;
        justify-content: center;
        margin-bottom: 20px;
    }
    .search input{
        padding: 10px;
        width: 50%;
        margin-right: 10px;
    }
    .search button{
        padding: 10px;
        background-color: #005bb5;
        color: white;
        border: none;
    }
    .addStudentButton {
       padding: 10px;
       background-color: #005bb5;
       color: white;
       border: none;
       margin: 5px;
       text-decoration: none;
    }
    .search button:hover{
        background-color: #004080;
    }
    .editButton{
        background-color: #4CAF50;
        color: white;
        padding: 5px 10px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        border-radius: 5px; 
    }
    .editButton:hover{
        background-color: green;
    }
    .deleteButton{
        background-color: rgba(255, 0, 0, 0.648);
        color: white;
        padding: 5px 10px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        border-radius: 5px; 
    }
    .deleteButton:hover{
        background-color: #da190b;
    }
</style>    
@endsection

@section('content')
            <section>
                <h2>Students</h2>
                <form action="{{route('students.index')}}" method="GET">
                <div class="search">
                    <input type="text" placeholder="search" id="search" name="search" value="{{request('search')}}">
                    <button type="submit">Search</button>
                    <a class="addStudentButton" href="{{URL('students/add')}}">Add Student</a>
                </div>
                </form>
                <table>
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>email</th>
                        <th>age</th>
                        <th>Date of Birth</th>
                        <th>Gender</th>
                        <th>Score</th>
                        <th>Actions</th>                        
                    </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                        <tr>
                            <td>{{$student->id}}</td>
                            <td>{{$student->name}}</td>
                            <td>{{$student->email}}</td>
                            <td>{{$student->age}}</td>
                            <td>{{$student->date_of_birth}}</td>
                            <td>{{$student->gender}}</td>
                            <td>{{$student->score}}</td>
                            <td>
                                <a href="{{route('students.edit',$student->id)}}" class="editButton">Edit</a>
                                <form action="{{route('students.destroy',$student->id)}}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this student?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                            
                        @endforeach
                    </tbody>
                </table>
                <div class="paginationDIV">
                    {{$students->
                    appends(request()->query())
                    ->links('pagination::bootstrap-5')}}
                </div>
            </section>
            @endsection
        
        
    