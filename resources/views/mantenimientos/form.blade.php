@extends('layouts.app')

@section('titulo', 'Nuevo mantenimiento')

@section('contenido')
    <div class="card shadow-sm" style="max-width: 860px;">
        <div class="card-header bg-aciel-primary text-white">
            <h5 class="mb-0">Nuevo mantenimiento</h5>
        </div>
        <form method="POST" action="{{ route('mantenimientos.store') }}">
            @csrf
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="id_activo" class="form-label">Activo <span class="text-danger">*</span></label>
                        <select id="id_activo" name="id_activo" required class="form-select @error('id_activo') is-invalid @enderror">
                            <option value="">Seleccione un activo...</option>
                            @foreach($activos as $activo)
                                <option value="{{ $activo->id }}" @selected((int) old('id_activo') === $activo->id)>
                                    {{ $activo->numero_placa }} — {{ $activo->serial }} — {{ $activo->tipo?->nombre }} ({{ $activo->etiquetaEstado() }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_activo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
                        <select id="tipo" name="tipo" required class="form-select @error('tipo') is-invalid @enderror">
                            @foreach($tipos as $valor => $etiqueta)
                                <option value="{{ $valor }}" @selected(old('tipo', 'Preventivo') === $valor)>{{ $etiqueta }}</option>
                            @endforeach
                        </select>
                        @error('tipo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="estado" class="form-label">Estado <span class="text-danger">*</span></label>
                        <select id="estado" name="estado" required class="form-select @error('estado') is-invalid @enderror">
                            @foreach($estados as $valor => $etiqueta)
                                <option value="{{ $valor }}" @selected(old('estado', 'Pendiente') === $valor)>{{ $etiqueta }}</option>
                            @endforeach
                        </select>
                        @error('estado')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="id_tecnico" class="form-label">Técnico</label>
                        <select id="id_tecnico" name="id_tecnico" class="form-select @error('id_tecnico') is-invalid @enderror">
                            <option value="">Sin asignar</option>
                            @foreach($tecnicos as $tecnico)
                                <option value="{{ $tecnico->id }}" @selected((int) old('id_tecnico') === $tecnico->id)>{{ $tecnico->nombre_completo }}</option>
                            @endforeach
                        </select>
                        @error('id_tecnico')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="fecha_programada" class="form-label">Fecha programada</label>
                        <input type="date" id="fecha_programada" name="fecha_programada"
                               value="{{ old('fecha_programada') }}"
                               class="form-control @error('fecha_programada') is-invalid @enderror">
                        @error('fecha_programada')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="fecha_realizacion" class="form-label">Fecha de realización</label>
                        <input type="date" id="fecha_realizacion" name="fecha_realizacion"
                               value="{{ old('fecha_realizacion') }}"
                               class="form-control @error('fecha_realizacion') is-invalid @enderror">
                        @error('fecha_realizacion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="costo" class="form-label">Costo</label>
                        <input type="number" id="costo" name="costo" step="0.01" min="0"
                               value="{{ old('costo') }}"
                               class="form-control @error('costo') is-invalid @enderror">
                        @error('costo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="proveedor" class="form-label">Proveedor</label>
                        <input type="text" id="proveedor" name="proveedor" maxlength="200"
                               value="{{ old('proveedor') }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label for="descripcion" class="form-label">Descripción del trabajo</label>
                        <textarea id="descripcion" name="descripcion" rows="4"
                                  class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion') }}</textarea>
                        @error('descripcion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <button type="submit" class="btn btn-aciel">Guardar</button>
                <a href="{{ route('mantenimientos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
