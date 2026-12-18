@extends('layouts.app')

@section('title', 'Editar alumno')

@section('content')
    <h1>Editar alumno · {{ $student->matricula }}</h1>
    @include('students._form', ['student' => $student, 'users' => $users])
@endsection
