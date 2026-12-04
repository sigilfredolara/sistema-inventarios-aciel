@extends('layouts.app')

@section('titulo', 'Registrar devolución')

@section('contenido')
    <div class="card shadow-sm" style="max-width: 760px;">
        <div class="card-header bg-aciel-primary text-white">
            <h5 class="mb-0">Registrar devolución</h5>
        </div>
        <form method="POST" action="{{ route('asignaciones.devolver.store', $asignacion) }}">
            @csrf
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>{{ $asignacion->activo?->numero_placa }}</strong>
                    ({{ $asignacion->activo?->serial }}) asignado a
                    <strong>{{ $asignacion->empleado?->nombre_completo }}</strong>
                    el {{ $asignacion->fecha_asignacion?->format('d/m/Y H:i') }}.
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="estado_final" class="form-label">Estado final del activo <span class="text-danger">*</span></label>
                        <select id="estado_final" name="estado_final" required class="form-select @error('estado_final') is-invalid @enderror">
                            <option value="Disponible" @selected(old('estado_final', 'Disponible') === 'Disponible')>Disponible</option>
                            <option value="Mantenimiento" @selected(old('estado_final') === 'Mantenimiento')>Mantenimiento</option>
                            <option value="De baja" @selected(old('estado_final') === 'De baja')>De baja</option>
                        </select>
                        @error('estado_final')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="motivo" class="form-label">Observaciones de la devolución</label>
                        <textarea id="motivo" name="motivo" rows="3" maxlength="500"
                                  class="form-control @error('motivo') is-invalid @enderror">{{ old('motivo') }}</textarea>
                        @error('motivo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <button type="submit" class="btn btn-aciel">Registrar devolución</button>
                <a href="{{ route('asignaciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
