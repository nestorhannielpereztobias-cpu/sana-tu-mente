@extends('admin.layouts.admin')
@section('title', 'Horario de ' . $item->nombre)

@php
  $ini = old('horarios', $item->horarios->map(fn ($h) => [
    'dia_semana' => $h->dia_semana,
    'hora_inicio' => $h->hora_inicio,
    'hora_fin' => $h->hora_fin,
    'duracion_minutos' => $h->duracion_minutos,
  ])->values());
@endphp

@section('content')
  <h1 class="h3 fw-bold mb-1">Horario de atención</h1>
  <p class="text-muted mb-4">{{ $item->nombre }}</p>

  <form method="POST" action="{{ route('admin.horarios.update', $item) }}" class="card border-0 shadow-sm p-4">
    @csrf @method('PUT')

    <div class="d-flex justify-content-between align-items-center mb-2">
      <h2 class="h5 fw-bold mb-0"><i class="bi bi-calendar-week text-primary me-1"></i>Bloques semanales</h2>
      <button type="button" id="agregar" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i>Agregar bloque</button>
    </div>
    <p class="text-muted small">
      Cada bloque se divide en citas de la duración indicada. Ejemplo: lunes de 09:00 a 13:00 con 30 min genera 8 citas.
      Puedes poner varios bloques el mismo día (por ejemplo, mañana y tarde).
    </p>

    <div id="lista"></div>

    <div class="d-flex justify-content-end gap-2 mt-4">
      <a href="{{ route('admin.specialists.index') }}" class="btn btn-outline-secondary">Cancelar</a>
      <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Guardar horario</button>
    </div>
  </form>
@endsection

@section('scripts')
<script>
$(function () {
  const ini = @json($ini);
  const dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
  const opciones = dias.map((d, k) => `<option value="${k + 1}">${d}</option>`).join('');
  let n = 0;

  function agregar(h) {
    const i = n++;
    const $f = $(`
      <div class="row g-2 mb-2 fila align-items-center">
        <div class="col-md-3"><select name="horarios[${i}][dia_semana]" class="form-select form-select-sm">${opciones}</select></div>
        <div class="col-4 col-md-2"><input type="time" name="horarios[${i}][hora_inicio]" class="form-control form-control-sm" required></div>
        <div class="col-4 col-md-2"><input type="time" name="horarios[${i}][hora_fin]" class="form-control form-control-sm" required></div>
        <div class="col-4 col-md-3">
          <div class="input-group input-group-sm">
            <input type="number" name="horarios[${i}][duracion_minutos]" min="10" max="240" step="5" class="form-control" required>
            <span class="input-group-text">min</span>
          </div>
        </div>
        <div class="col-12 col-md-2 text-end"><button type="button" class="btn btn-sm btn-outline-danger quitar"><i class="bi bi-x-lg"></i></button></div>
      </div>`);
    $f.find('select').val(h?.dia_semana ?? 1);
    $f.find('[name$="[hora_inicio]"]').val(h?.hora_inicio ?? '09:00');
    $f.find('[name$="[hora_fin]"]').val(h?.hora_fin ?? '13:00');
    $f.find('[name$="[duracion_minutos]"]').val(h?.duracion_minutos ?? 30);
    $('#lista').append($f);
  }

  $('#agregar').on('click', () => agregar());
  $(document).on('click', '.quitar', function () { $(this).closest('.fila').remove(); });
  ini.forEach(agregar);
});
</script>
@endsection