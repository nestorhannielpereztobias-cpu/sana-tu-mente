@extends('admin.layouts.admin')
@section('title', 'Estadísticas')

@section('content')
  <h1 class="h3 fw-bold mb-4">Estadísticas de escalas</h1>

  <form method="GET" class="card border-0 shadow-sm p-3 mb-4">
    <div class="row g-2 align-items-end">
      <div class="col-md-4">
        <label class="form-label small mb-1">Escala</label>
        <select name="escala" class="form-select">
          <option value="">Todas</option>
          @foreach($escalas as $e)
            <option value="{{ $e->id }}" {{ (int) $escalaId === $e->id ? 'selected' : '' }}>{{ $e->nombre }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small mb-1">Desde</label>
        <input type="date" name="desde" value="{{ $desde }}" class="form-control">
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small mb-1">Hasta</label>
        <input type="date" name="hasta" value="{{ $hasta }}" class="form-control">
      </div>
      <div class="col-md-4 d-flex gap-2">
        <button class="btn btn-primary flex-fill"><i class="bi bi-funnel me-1"></i>Filtrar</button>
        <a href="{{ route('admin.stats.index') }}" class="btn btn-outline-secondary">Limpiar</a>
      </div>
    </div>
    @if($errors->any())<div class="text-danger small mt-2">{{ $errors->first() }}</div>@endif
  </form>

  <div class="row g-3 mb-4">
    @foreach([['Resultados', $total, 'bi-clipboard2-check'], ['Personas distintas', $personas, 'bi-people'], ['Puntaje promedio', $promedio, 'bi-graph-up']] as [$t, $v, $i])
      <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 text-center">
          <i class="bi {{ $i }} text-primary fs-3"></i>
          <div class="h2 fw-bold mb-0">{{ $v }}</div>
          <div class="text-muted small">{{ $t }}</div>
        </div>
      </div>
    @endforeach
  </div>

  @if($total === 0)
    <div class="alert alert-secondary">No hay resultados con estos filtros.</div>
  @else
    <div class="row g-4">
      <div class="col-lg-7">
        <div class="card border-0 shadow-sm p-4">
          <h2 class="h5 fw-bold mb-3">Resultados por rango</h2>
          <canvas id="grafica" height="220"></canvas>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
          <div class="table-responsive">
            <table class="table align-middle mb-0">
              <thead class="table-light"><tr><th>Rango</th><th class="text-end">Cantidad</th><th class="text-end">%</th></tr></thead>
              <tbody>
                @foreach($porRango as $r)
                  <tr><td class="small">{{ $r->etiqueta }}</td><td class="text-end">{{ $r->total }}</td><td class="text-end">{{ $r->porcentaje }}%</td></tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    @if($porEscala->isNotEmpty())
      <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white fw-bold">Resumen por escala</div>
        <div class="table-responsive">
          <table class="table mb-0">
            <thead class="table-light"><tr><th>Escala</th><th class="text-end">Resultados</th><th class="text-end">Promedio</th></tr></thead>
            <tbody>
              @foreach($porEscala as $e)
                <tr><td>{{ $e->escala_nombre }}</td><td class="text-end">{{ $e->total }}</td><td class="text-end">{{ round($e->promedio, 1) }}</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    @endif

    <p class="text-muted small mt-3">Solo se cuentan resultados de pacientes y agendadores. No se muestran respuestas individuales.</p>
  @endif
@endsection

@section('scripts')
@if($total > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
  new Chart(document.getElementById('grafica'), {
    type: 'bar',
    data: {
      labels: @json($porRango->pluck('etiqueta')),
      datasets: [{ label: 'Resultados', data: @json($porRango->pluck('total')), backgroundColor: '#0d6efd' }]
    },
    options: {
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
  });
</script>
@endif
@endsection