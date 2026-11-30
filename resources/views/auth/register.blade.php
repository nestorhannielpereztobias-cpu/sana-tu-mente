@extends('layouts.app')
@section('title', 'Registro')

@section('content')
  <main class="container" style="padding-top: 110px; padding-bottom: 60px; max-width: 440px;">
    <div class="card border-0 shadow-sm p-4">
      <h1 class="h4 fw-bold text-center mb-1">Crear cuenta</h1>
      <p class="text-muted text-center small mb-4">Regístrate para contestar evaluaciones.</p>

      @if($errors->any())
        <div class="alert alert-danger py-2">
          <ul class="mb-0 small">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
      @endif

      <form method="POST" action="{{ route('registro.post') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label">Nombre</label>
          <input type="text" name="name" value="{{ old('name') }}" class="form-control" required autofocus>
        </div>
        <div class="mb-3">
          <label class="form-label">Correo</label>
          <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Contraseña</label>
          <input type="password" name="password" class="form-control" minlength="8" required>
          <div class="form-text">Mínimo 8 caracteres.</div>
        </div>
        <div class="mb-3">
          <label class="form-label">Confirmar contraseña</label>
          <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100 fw-bold">Registrarme</button>
      </form>

      <p class="text-center small mt-3 mb-0">¿Ya tienes cuenta? <a href="{{ route('login') }}">Ingresa</a></p>
    </div>
  </main>
@endsection