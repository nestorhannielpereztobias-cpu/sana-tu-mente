@extends('layouts.app')
@section('title', 'Mis citas')

@section('content')
  <main class="container" style="padding-top: 110px; padding-bottom: 60px; max-width: 800px;">
    <h1 class="h3 fw-bold mb-4">Mis citas</h1>

    @if(session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
    @error('cita')<div class="alert alert-warning">{{ $message }}</div>@enderror

    <div class="card border-0 shadow-sm">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr><th>Fecha y hora</th><th>Especialista</th><th>Estado</th><th></th></tr>
          </thead>
          <tbody>
            @forelse($citas as $c)
              <tr>
                <td class="fw-semibold">{{ $c->fecha_hora->format('d/m/Y H:i') }}<br><small class="text-muted fw-normal">{{ $c->duracion_minutos }} min</small></td>
                <td>{{ $c->especialista_nombre }}</td>
                <td><span class="badge {{ $c->estado === 'agendada' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($c->estado) }}</span></td>
                <td class="text-end">
                  @if($c->estado === 'agendada' && $c->fecha_hora->isFuture())
                    <form action="{{ route('citas.cancelar', $c) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('¿Cancelar esta cita?')">
                      @csrf @method('PATCH')
                      <button class="btn btn-sm btn-outline-danger">Cancelar</button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center text-muted py-4">Aún no tienes citas. Elige un horario en el perfil de un especialista.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if($citas->hasPages())
        <div class="card-footer bg-white">{{ $citas->links() }}</div>
      @endif
    </div>
  </main>
@endsection