@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
    <div class="card" style="max-width:420px;margin:40px auto;">
        <img src="{{ asset('Logo-CEEMac1-300x259.png') }}" alt="C.E.E.M.A.C." class="auth-logo">
        <h1>Iniciar sesión</h1>
        <p class="muted">Sistema de Control Escolar · Iglesia Eliasista de México</p>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="field">
                <label for="email">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="field">
                <label for="password">Contraseña</label>
                <input id="password" type="password" name="password" required>
            </div>

            <div class="field">
                <label style="display:flex;align-items:center;gap:8px;font-weight:500;">
                    <input type="checkbox" name="remember" value="1" style="width:auto;">
                    Recordarme
                </label>
            </div>

            <button class="btn" type="submit">Entrar</button>
        </form>
    </div>
@endsection
