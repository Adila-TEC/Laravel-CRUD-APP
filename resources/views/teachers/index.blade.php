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
    .addStudentButton {
        padding: 10px;
        background-color: #005bb5;
        color: white;
        border: none;
        margin: 5px 5px;
        text-decoration: none;
        display: inline-block;
        border-radius: 5px;
        transition: background-color 0.3s ease, transform 0.2s ease; /*makes the hover feel animated and polished*/
    }

    .addStudentButton:hover {
        color: white; /* Prevent text turning blue */
        background-color: #004494; /* Slightly darker blue on hover */
        transform: scale(1.05); /* Subtle zoom effect */
        text-decoration: none; /* Prevent underline */
    }
</style>    
@endsection
@section('content')
            <section>
                <h2>Teachers</h2>
                <form action="{{route('teachers.index')}}" method="GET">
                <div class="search">
                    <input type="text" placeholder="search"id="search" name="search">
                    <button type="submit">Search</button>
                    <a href="{{route('teachers.add')}}" class="addStudentButton">Add Teacher</a>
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
                    @foreach($teachers as $teacher)
                    <tr>
                        <td>{{$teacher->id}}</td>
                        <td>{{$teacher->name}}</td>
                        <td>{{$teacher->email}}</td>
                        <td>{{$teacher->age}}</td>
                        <td>{{$teacher->date_of_birth}}</td>
                        <td>{{$teacher->gender}}</td>
                        <td>{{$teacher->score}}</td>
                        <td>
                                <a href="{{route('teachers.edit',$teacher->id)}}" class="editButton">Edit</a>
                                <form action="{{route('teachers.destroy',$teacher->id)}}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this teacher?')">Delete</button>
                                </form>
                            </td>
                    </tr>
                    @endforeach    
                    </tbody>
                </table>
                <div class="paginationDIV">
                    {{$teachers->links('pagination::bootstrap-5')}}
                </div>
            </section>
            @endsection
        
