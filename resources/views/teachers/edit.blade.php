@extends('layouts.app')


@section('styles')
<style>
    section {
        width: 100%;
        margin: 40px auto;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .card {
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border: none;
    }

    .card-header {
        border-top-left-radius: 8px;
        border-top-right-radius: 8px;
        padding: 16px 24px;        
    }
    
    .card-body {
        padding: 24px;
        background-color: #f9f9f9;
    }

    .form-label {
        font-weight: 600;
        margin-bottom: 6px;
        display: block;
    }

    .form-control {
        border-radius: 6px;
        border: 1px solid #ccc;
        padding: 10px 12px;
        font-size: 15px;
        transition: border-color 0.3s ease;
    }

    .form-control:focus {
        border-color: #007bff;
        outline: none;
        box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
    }

    .form-check {
        margin-right: 20px;
    }

    .form-check-input {
        margin-top: 4px;
    }

    .btn-success {
        background-color: #005bb5;
        border: none;
        padding: 10px 20px;
        font-size: 16px;
        border-radius: 6px;
        transition: background-color 0.3s ease;
    }

    .btn-success:hover {
        background-color: #024e85;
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
    transition: background-color 0.3s ease, transform 0.2s ease;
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
<a href="{{route('teachers.index')}}" class="addStudentButton">Back</a>
<section>    
    <div class="card shadow-1g">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit Teacher</h5>
        </div>
        <div class="card-body">
            <form action="{{route('teachers.update',$teacher->id)}}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{$teacher->name}}">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email"  value="{{$teacher->email}}">
            </div>
            <div class="mb-3">
                <label for="date_of_birth" class="form-label">Date Of Birth</label>
                <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" value="{{$teacher->date_of_birth}}" >
            </div>
            <div class="mb-3">
                <label for="age" class="form-label">Age</label>
                <input type="number" class="form-control" id="age" name="age" value="{{$teacher->age}}" >
            </div>
            <div class="mb-3">
                <label class="form-label">Gender</label>
                <div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="male" value="male"
                        {{$teacher->gender == 'male' ? 'checked' : ''}} > <!-- if condition that is gender is m , true means checked but if false empty string -->
                        <label class="form-check-label" for="male">Male</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="female" value="female"
                        {{$teacher->gender == 'female' ? 'checked' : ''}}>
                        <label class="form-check-label" for="female">Female</label>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="score" class="form-label">Score</label>
                <input type="number" class="form-control" id="score" name="score" value="{{$teacher->score}}" >
            </div>
            <button type="submit" class="btn btn-success">Update</button>
            </form>
        </div>
    </div>
</section>
@endsection