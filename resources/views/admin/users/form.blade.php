@extends('admin.layouts.admin')
@section('title', 'Editar usuario')

@php
  $esYo = $item->id === auth()->id();
  $activo = old() ? (bool) old('activo') : $item->activo;
  $rolActual = old('rol', $item->rol);
@endphp

@section('content')
  <h1 class="h3 fw-bold mb-4">Editar usuario</h1>

  <form method="POST" action="{{ route('admin.users.update', $item) }}" class="card border-0 shadow-sm p-4" style="max-width: 600px;">
    @csrf @method('PUT')

    <div class="mb-3">
      <label class="form-label">Nombre</label>
      <input type="text" class="form-control" value="{{ $item->name }}" disabled>
    </div>
    <div class="mb-3">
      <label class="form-label">Correo</label>
      <input type="text" class="form-control" value="{{ $item->email }}" disabled>
    </div>

    <div class="mb-3">
      <label class="form-label">Rol</label>
      <select name="rol" class="form-select" {{ $esYo ? 'disabled' : '' }}>
        @foreach(\App\Models\User::ROLES as $r)
          <option value="{{ $r }}" {{ $rolActual === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
        @endforeach
      </select>
      <div class="form-text">
        Paciente: contesta escalas. Agendador: además agenda citas. Administrador: además entra al panel.
      </div>
    </div>

    <div class="form-check form-switch mb-4">
      <input class="form-check-input" type="checkbox" name="activo" id="activo" value="1" {{ $activo ? 'checked' : '' }} {{ $esYo ? 'disabled' : '' }}>
      <label class="form-check-label" for="activo">Cuenta activa</label>
    </div>

    @if($esYo)
      <div class="alert alert-info py-2 small">Es tu cuenta: no puedes cambiar tu propio rol ni desactivarla.</div>
    @endif

    <div class="d-flex justify-content-end gap-2">
      <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Cancelar</a>
      @unless($esYo)
        <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Guardar</button>
      @endunless
    </div>
  </form>
@endsection