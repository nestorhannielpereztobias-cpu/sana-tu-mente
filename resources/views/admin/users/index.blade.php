@extends('admin.layouts.admin')
@section('title', 'Usuarios')

@section('content')
  <h1 class="h3 fw-bold mb-4">Usuarios y permisos</h1>

  <form method="GET" class="card border-0 shadow-sm p-3 mb-3">
    <div class="row g-2">
      <div class="col-md-5">
        <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Buscar por nombre o correo">
      </div>
      <div class="col-6 col-md-2">
        <select name="rol" class="form-select">
          <option value="">Todos los roles</option>
          @foreach(\App\Models\User::ROLES as $r)
            <option value="{{ $r }}" {{ $rol === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-6 col-md-2">
        <select name="estado" class="form-select">
          <option value="">Cualquier estado</option>
          <option value="activo" {{ $estado === 'activo' ? 'selected' : '' }}>Activos</option>
          <option value="inactivo" {{ $estado === 'inactivo' ? 'selected' : '' }}>Inactivos</option>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary flex-fill"><i class="bi bi-search me-1"></i>Buscar</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Limpiar</a>
      </div>
    </div>
  </form>

  <div class="card border-0 shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Registro</th><th class="text-end">Acciones</th></tr>
        </thead>
        <tbody>
          @forelse($usuarios as $u)
            @php
              $color = ['administrador' => 'bg-danger', 'agendador' => 'bg-info text-dark', 'paciente' => 'bg-secondary'][$u->rol] ?? 'bg-secondary';
            @endphp
            <tr>
              <td class="fw-semibold">{{ $u->name }}
                @if($u->id === auth()->id())<span class="badge bg-light text-dark border ms-1">Tú</span>@endif
              </td>
              <td>{{ $u->email }}</td>
              <td><span class="badge {{ $color }}">{{ ucfirst($u->rol) }}</span></td>
              <td><span class="badge {{ $u->activo ? 'bg-success' : 'bg-secondary' }}">{{ $u->activo ? 'Activo' : 'Inactivo' }}</span></td>
              <td>{{ $u->created_at?->format('d/m/Y') }}</td>
              <td class="text-end">
                <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No se encontraron usuarios.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($usuarios->hasPages())
      <div class="card-footer bg-white">{{ $usuarios->links() }}</div>
    @endif
  </div>
@endsection