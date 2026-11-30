@extends('layouts.app')
@section('title', 'Ingresar')

@section('content')
  <main class="container" style="padding-top: 110px; padding-bottom: 60px; max-width: 440px;">
    <div class="card border-0 shadow-sm p-4">
      <h1 class="h4 fw-bold text-center mb-1">Ingresar</h1>
      <p class="text-muted text-center small mb-4">Accede para contestar evaluaciones.</p>

      @error('credenciales')
        <div class="alert alert-danger py-2">{{ $message }}</div>
      @enderror

      <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label">Correo</label>
          <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
          @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label">Contraseña</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" name="recordar" id="recordar" value="1">
          <label class="form-check-label" for="recordar">Mantener la sesión iniciada</label>
        </div>
        <button class="btn btn-primary w-100 fw-bold">Entrar</button>
      </form>

      <p class="text-center small mt-3 mb-0">¿No tienes cuenta? <a href="{{ route('registro') }}">Regístrate</a></p>
    </div>
  </main>
@endsection