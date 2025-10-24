@extends('layouts.app')

@section('script')
<script>alert('press OK if your smart 😁');</script>
@endsection

@section('content')
<section>
    <h2>About us</h2>
    <p>this is a simple html, css template</p>
    <p>Name: {{$name}} </p>
    <p>ID: {{$id}}</p>
</section>
@endsection