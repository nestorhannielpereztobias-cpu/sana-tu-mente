@extends('layouts.app')

@section('title', 'Resultado - ' . $resultado->escala_nombre)

@section('extra-styles')
  .solo-impresion { display: none; }
  @media print {
    .navbar, footer, .no-print { display: none !important; }
    body { background: #fff !important; }
    main { padding-top: 0 !important; }
    .card { box-shadow: none !important; border: 1px solid #ccc !important; }
    .reveal { opacity: 1 !important; animation: none !important; }
    .solo-impresion { display: block !important; }
  }
@endsection

@section('content')
  <main class="container" style="padding-top: 110px; padding-bottom: 60px; max-width: 700px;">

    <div class="solo-impresion text-center mb-4">
      <h2 class="h4 fw-bold mb-0">Sana tu mente</h2>
      <small>Salud mental y medicina del sueño</small>
    </div>

    <div class="card border-0 shadow-sm p-4 p-md-5 text-center">
      <i class="bi bi-clipboard2-pulse text-primary display-4 no-print"></i>
      <h1 class="h3 fw-bold mt-2">{{ $resultado->escala_nombre }}</h1>

      <p class="text-muted small mb-0">
        {{ $resultado->usuario->name }} · {{ $resultado->creado_en->format('d/m/Y H:i') }}
      </p>

      <div class="display-4 fw-bold text-primary my-3">
        {{ $resultado->puntaje }} <small class="fs-5 text-muted">/ {{ $resultado->puntaje_maximo }}</small>
      </div>

      @if($resultado->rango_texto)
        <div class="alert alert-primary">{{ $resultado->rango_texto }}</div>
      @else
        <div class="alert alert-secondary">No hay una interpretación configurada para este puntaje.</div>
      @endif

      <p class="text-muted small">
        Este resultado es orientativo y no sustituye una valoración profesional.
      </p>

      <div class="d-flex justify-content-center gap-2 mt-3 flex-wrap no-print">
        <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
          <i class="bi bi-printer me-1"></i>Imprimir
        </button>
        @if($resultado->escala_id)
          <a href="{{ route('escalas.show', $resultado->escala_id) }}" class="btn btn-outline-primary">Repetir</a>
        @endif
        <a href="{{ route('resultados.index') }}" class="btn btn-outline-primary">Mis resultados</a>
        <a href="{{ url('/#especialistas') }}" class="btn btn-primary">Ver especialistas</a>
      </div>
    </div>
  </main>
@endsection