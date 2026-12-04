@extends('layouts.app')

@section('titulo', 'Realizar mantenimiento')

@section('contenido')
    <div class="card shadow-sm" style="max-width: 820px;">
        <div class="card-header bg-aciel-primary text-white">
            <h5 class="mb-0">Realizar mantenimiento #{{ $mantenimiento->id }}</h5>
        </div>
        <form method="POST" action="{{ route('mantenimientos.realizar.store', $mantenimiento) }}">
            @csrf
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>{{ $mantenimiento->activo?->numero_placa }}</strong>
                    ({{ $mantenimiento->activo?->serial }})<br>
                    {{ $mantenimiento->etiquetaTipo() }} &middot; Programado: {{ $mantenimiento->fecha_programada?->format('d/m/Y') ?: '—' }}
                    @if($mantenimiento->descripcion)
                        <div class="mt-1">{{ $mantenimiento->descripcion }}</div>
                    @endif
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="fecha_realizacion" class="form-label">Fecha de realización</label>
                        <input type="date" id="fecha_realizacion" name="fecha_realizacion"
                               value="{{ old('fecha_realizacion', now()->format('Y-m-d')) }}"
                               class="form-control @error('fecha_realizacion') is-invalid @enderror">
                        @error('fecha_realizacion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="costo" class="form-label">Costo final</label>
                        <input type="number" id="costo" name="costo" step="0.01" min="0"
                               value="{{ old('costo', $mantenimiento->costo) }}"
                               class="form-control @error('costo') is-invalid @enderror">
                        @error('costo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="estado_final" class="form-label">Estado final del activo <span class="text-danger">*</span></label>
                        <select id="estado_final" name="estado_final" required class="form-select @error('estado_final') is-invalid @enderror">
                            <option value="Disponible" @selected(old('estado_final', 'Disponible') === 'Disponible')>Disponible</option>
                            <option value="Asignado" @selected(old('estado_final') === 'Asignado')>Asignado</option>
                            <option value="De baja" @selected(old('estado_final') === 'De baja')>De baja</option>
                        </select>
                        @error('estado_final')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="descripcion" class="form-label">Trabajo realizado</label>
                        <textarea id="descripcion" name="descripcion" rows="4"
                                  class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $mantenimiento->descripcion) }}</textarea>
                        @error('descripcion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <button type="submit" class="btn btn-aciel">Completar mantenimiento</button>
                <a href="{{ route('mantenimientos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
