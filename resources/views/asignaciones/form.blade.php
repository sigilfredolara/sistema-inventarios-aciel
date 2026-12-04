@extends('layouts.app')

@section('titulo', 'Nueva asignación')

@section('contenido')
    <div class="card shadow-sm" style="max-width: 760px;">
        <div class="card-header bg-aciel-primary text-white">
            <h5 class="mb-0">Nueva asignación</h5>
        </div>
        <form method="POST" action="{{ route('asignaciones.store') }}">
            @csrf
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="id_activo" class="form-label">Activo disponible <span class="text-danger">*</span></label>
                        <select id="id_activo" name="id_activo" required class="form-select @error('id_activo') is-invalid @enderror">
                            <option value="">Seleccione un activo...</option>
                            @foreach($activos as $activo)
                                <option value="{{ $activo->id }}" @selected((int) old('id_activo') === $activo->id)>
                                    {{ $activo->numero_placa }} — {{ $activo->serial }} — {{ $activo->tipo?->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_activo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @if($activos->isEmpty())
                            <div class="form-text text-danger">No hay activos disponibles para asignar.</div>
                        @endif
                    </div>

                    <div class="col-12">
                        <label for="id_empleado" class="form-label">Empleado <span class="text-danger">*</span></label>
                        <select id="id_empleado" name="id_empleado" required class="form-select @error('id_empleado') is-invalid @enderror">
                            <option value="">Seleccione un empleado...</option>
                            @foreach($empleados as $empleado)
                                <option value="{{ $empleado->id }}" @selected((int) old('id_empleado') === $empleado->id)>
                                    {{ $empleado->nombre_completo }} — {{ $empleado->documento }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_empleado')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label for="motivo" class="form-label">Motivo / observaciones</label>
                        <textarea id="motivo" name="motivo" rows="3" maxlength="500"
                                  class="form-control @error('motivo') is-invalid @enderror"
                                  placeholder="Motivo de la asignación (opcional)">{{ old('motivo') }}</textarea>
                        @error('motivo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <button type="submit" class="btn btn-aciel">Registrar asignación</button>
                <a href="{{ route('asignaciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
