@extends('layouts.app')

@section('titulo', ($activo ? 'Editar activo' : 'Nuevo activo'))

@section('contenido')
    @php
        $editando = $activo !== null;
        $accion = $editando ? route('activos.update', $activo) : route('activos.store');
    @endphp

    <form method="POST" action="{{ $accion }}">
        @csrf

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-aciel-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ $editando ? 'Editar activo' : 'Nuevo activo' }}</h5>
                @if($editando)
                    <a href="{{ route('activos.show', $activo) }}" class="btn btn-sm btn-outline-light">Ver ficha</a>
                @endif
            </div>
            <div class="card-body">
                <h6 class="text-aciel-primary fw-bold mb-3">Identificación</h6>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="numero_placa" class="form-label">Número de placa <span class="text-danger">*</span></label>
                        <input type="text" id="numero_placa" name="numero_placa"
                               value="{{ old('numero_placa', $activo?->numero_placa) }}" maxlength="50" required
                               class="form-control @error('numero_placa') is-invalid @enderror">
                        @error('numero_placa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label for="serial" class="form-label">Serial <span class="text-danger">*</span></label>
                        <input type="text" id="serial" name="serial"
                               value="{{ old('serial', $activo?->serial) }}" maxlength="100" required
                               class="form-control @error('serial') is-invalid @enderror">
                        @error('serial')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label for="marca" class="form-label">Marca</label>
                        <input type="text" id="marca" name="marca"
                               value="{{ old('marca', $activo?->marca) }}" maxlength="100"
                               class="form-control @error('marca') is-invalid @enderror">
                        @error('marca')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label for="modelo" class="form-label">Modelo</label>
                        <input type="text" id="modelo" name="modelo"
                               value="{{ old('modelo', $activo?->modelo) }}" maxlength="100"
                               class="form-control @error('modelo') is-invalid @enderror">
                        @error('modelo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <h6 class="text-aciel-primary fw-bold mb-3 mt-4">Clasificación y asignación</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="id_tipo" class="form-label">Tipo de activo <span class="text-danger">*</span></label>
                        <select id="id_tipo" name="id_tipo" required class="form-select @error('id_tipo') is-invalid @enderror">
                            <option value="">Seleccione...</option>
                            @foreach($tipos as $tipo)
                                <option value="{{ $tipo->id }}" @selected((int) old('id_tipo', $activo?->id_tipo) === $tipo->id)>{{ $tipo->nombre }}</option>
                            @endforeach
                        </select>
                        @error('id_tipo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="estado" class="form-label">Estado <span class="text-danger">*</span></label>
                        <select id="estado" name="estado" required class="form-select @error('estado') is-invalid @enderror">
                            @foreach($estados as $valor => $etiqueta)
                                <option value="{{ $valor }}" @selected(old('estado', $activo?->etiquetaEstado()) === $valor)>{{ $etiqueta }}</option>
                            @endforeach
                        </select>
                        @error('estado')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="id_empleado_asignado" class="form-label">Empleado asignado</label>
                        <select id="id_empleado_asignado" name="id_empleado_asignado" class="form-select @error('id_empleado_asignado') is-invalid @enderror">
                            <option value="">Sin asignar</option>
                            @foreach($empleados as $empleado)
                                <option value="{{ $empleado->id }}" @selected((int) old('id_empleado_asignado', $activo?->id_empleado_asignado) === $empleado->id)>
                                    {{ $empleado->nombre_completo }} — {{ $empleado->documento }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_empleado_asignado')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Para asignar formalmente use el módulo de Asignaciones.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="ubicacion_fisica" class="form-label">Ubicación física</label>
                        <input type="text" id="ubicacion_fisica" name="ubicacion_fisica"
                               value="{{ old('ubicacion_fisica', $activo?->ubicacion_fisica) }}" maxlength="200"
                               class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label for="fecha_compra" class="form-label">Fecha de compra</label>
                        <input type="date" id="fecha_compra" name="fecha_compra"
                               value="{{ old('fecha_compra', $activo?->fecha_compra?->format('Y-m-d')) }}"
                               class="form-control @error('fecha_compra') is-invalid @enderror">
                        @error('fecha_compra')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-2">
                        <label for="fecha_fin_garantia" class="form-label">Fin de garantía</label>
                        <input type="date" id="fecha_fin_garantia" name="fecha_fin_garantia"
                               value="{{ old('fecha_fin_garantia', $activo?->fecha_fin_garantia?->format('Y-m-d')) }}"
                               class="form-control @error('fecha_fin_garantia') is-invalid @enderror">
                        @error('fecha_fin_garantia')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-2">
                        <label for="valor" class="form-label">Valor</label>
                        <input type="number" id="valor" name="valor" step="0.01" min="0"
                               value="{{ old('valor', $activo?->valor) }}"
                               class="form-control @error('valor') is-invalid @enderror">
                        @error('valor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <h6 class="text-aciel-primary fw-bold mb-3 mt-4">Especificaciones técnicas</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="procesador" class="form-label">Procesador</label>
                        <input type="text" id="procesador" name="procesador"
                               value="{{ old('procesador', $activo?->procesador) }}" maxlength="200" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label for="memoria_ram" class="form-label">Memoria RAM</label>
                        <input type="text" id="memoria_ram" name="memoria_ram"
                               value="{{ old('memoria_ram', $activo?->memoria_ram) }}" maxlength="100" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label for="disco_duro" class="form-label">Disco duro</label>
                        <input type="text" id="disco_duro" name="disco_duro"
                               value="{{ old('disco_duro', $activo?->disco_duro) }}" maxlength="200" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label for="sistema_operativo" class="form-label">Sistema operativo</label>
                        <input type="text" id="sistema_operativo" name="sistema_operativo"
                               value="{{ old('sistema_operativo', $activo?->sistema_operativo) }}" maxlength="100" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label for="mac" class="form-label">Dirección MAC</label>
                        <input type="text" id="mac" name="mac"
                               value="{{ old('mac', $activo?->mac) }}" maxlength="50" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label for="paquete_office" class="form-label">Paquete Office</label>
                        <input type="text" id="paquete_office" name="paquete_office"
                               value="{{ old('paquete_office', $activo?->paquete_office) }}" maxlength="100" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label for="antivirus" class="form-label">Antivirus</label>
                        <input type="text" id="antivirus" name="antivirus"
                               value="{{ old('antivirus', $activo?->antivirus) }}" maxlength="100" class="form-control">
                    </div>
                    <div class="col-12">
                        <label for="observaciones" class="form-label">Observaciones</label>
                        <textarea id="observaciones" name="observaciones" rows="3" maxlength="500"
                                  class="form-control @error('observaciones') is-invalid @enderror">{{ old('observaciones', $activo?->observaciones) }}</textarea>
                        @error('observaciones')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <button type="submit" class="btn btn-aciel">Guardar</button>
                <a href="{{ $editando ? route('activos.show', $activo) : route('activos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </div>
    </form>
@endsection
