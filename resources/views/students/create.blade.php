@extends('layouts.app')

@section('title', 'Nuevo alumno')

@section('content')
    <h1>Nuevo alumno</h1>
    @include('students._form', ['student' => $student, 'users' => $users])
@endsection
