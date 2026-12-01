@extends('layouts.app')

@section('title', 'Mis resultados')

@section('content')
  <main class="container" style="padding-top: 110px; padding-bottom: 60px; max-width: 800px;">
    <h1 class="h3 fw-bold mb-4">Mis resultados</h1>

    <div class="card border-0 shadow-sm">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr><th>Fecha</th><th>Escala</th><th>Puntaje</th><th>Resultado</th><th></th></tr>
          </thead>
          <tbody>
            @forelse($resultados as $r)
              <tr>
                <td>{{ $r->creado_en->format('d/m/Y H:i') }}</td>
                <td class="fw-semibold">{{ $r->escala_nombre }}</td>
                <td>{{ $r->puntaje }} / {{ $r->puntaje_maximo }}</td>
                <td class="small text-muted">{{ \Illuminate\Support\Str::limit($r->rango_texto ?? '—', 50) }}</td>
                <td class="text-end">
                  <a href="{{ route('resultados.show', $r) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center text-muted py-4">Aún no has contestado ninguna evaluación.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if($resultados->hasPages())
        <div class="card-footer bg-white">{{ $resultados->links() }}</div>
      @endif
    </div>
  </main>
@endsection