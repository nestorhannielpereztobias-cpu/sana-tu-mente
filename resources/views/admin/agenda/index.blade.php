@extends('admin.layouts.admin')
@section('title', 'Citas')

@section('content')
  <h1 class="h3 fw-bold mb-4">Citas agendadas</h1>

  <form method="GET" class="card border-0 shadow-sm p-3 mb-3">
    <div class="row g-2">
      <div class="col-md-3">
        <select name="periodo" class="form-select">
          <option value="proximas" {{ $periodo === 'proximas' ? 'selected' : '' }}>Próximas</option>
          <option value="pasadas" {{ $periodo === 'pasadas' ? 'selected' : '' }}>Pasadas</option>
          <option value="todas" {{ $periodo === 'todas' ? 'selected' : '' }}>Todas</option>
        </select>
      </div>
      <div class="col-md-3">
        <select name="estado" class="form-select">
          <option value="">Cualquier estado</option>
          <option value="agendada" {{ $estado === 'agendada' ? 'selected' : '' }}>Agendadas</option>
          <option value="cancelada" {{ $estado === 'cancelada' ? 'selected' : '' }}>Canceladas</option>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary flex-fill"><i class="bi bi-funnel me-1"></i>Filtrar</button>
        <a href="{{ route('admin.agenda.index') }}" class="btn btn-outline-secondary">Limpiar</a>
      </div>
    </div>
  </form>

  <div class="card border-0 shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr><th>Fecha y hora</th><th>Especialista</th><th>Agendó</th><th>Estado</th><th class="text-end">Acciones</th></tr>
        </thead>
        <tbody>
          @forelse($citas as $c)
            <tr>
              <td class="fw-semibold">{{ $c->fecha_hora->format('d/m/Y H:i') }}<br><small class="text-muted fw-normal">{{ $c->duracion_minutos }} min</small></td>
              <td>{{ $c->especialista_nombre }}</td>
              <td>{{ $c->usuario?->name }}<br><small class="text-muted">{{ $c->usuario?->email }}</small></td>
              <td><span class="badge {{ $c->estado === 'agendada' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($c->estado) }}</span></td>
              <td class="text-end">
                @if($c->estado === 'agendada')
                  <form action="{{ route('admin.agenda.cancelar', $c) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('¿Cancelar esta cita?')">
                    @csrf @method('PATCH')
                    <button class="btn btn-sm btn-outline-danger">Cancelar</button>
                  </form>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No hay citas con estos filtros.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($citas->hasPages())
      <div class="card-footer bg-white">{{ $citas->links() }}</div>
    @endif
  </div>
@endsection