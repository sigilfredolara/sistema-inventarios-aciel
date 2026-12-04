@extends('layouts.app')

@section('titulo', ($empleado ? 'Editar empleado' : 'Nuevo empleado'))

@section('contenido')
    @php
        $editando = $empleado !== null;
        $accion = $editando ? route('empleados.update', $empleado) : route('empleados.store');
    @endphp

    <div class="card shadow-sm">
        <div class="card-header bg-aciel-primary text-white">
            <h5 class="mb-0">{{ $editando ? 'Editar empleado' : 'Nuevo empleado' }}</h5>
        </div>
        <form method="POST" action="{{ $accion }}">
            @csrf
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nombres" class="form-label">Nombres <span class="text-danger">*</span></label>
                        <input type="text" id="nombres" name="nombres"
                               value="{{ old('nombres', $empleado?->nombres) }}"
                               maxlength="150" required
                               class="form-control @error('nombres') is-invalid @enderror">
                        @error('nombres')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="apellidos" class="form-label">Apellidos <span class="text-danger">*</span></label>
                        <input type="text" id="apellidos" name="apellidos"
                               value="{{ old('apellidos', $empleado?->apellidos) }}"
                               maxlength="150" required
                               class="form-control @error('apellidos') is-invalid @enderror">
                        @error('apellidos')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="documento" class="form-label">Documento <span class="text-danger">*</span></label>
                        <input type="text" id="documento" name="documento"
                               value="{{ old('documento', $empleado?->documento) }}"
                               maxlength="50" required
                               class="form-control @error('documento') is-invalid @enderror">
                        @error('documento')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" id="email" name="email"
                               value="{{ old('email', $empleado?->email) }}"
                               maxlength="200"
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" id="telefono" name="telefono"
                               value="{{ old('telefono', $empleado?->telefono) }}"
                               maxlength="50"
                               class="form-control @error('telefono') is-invalid @enderror">
                        @error('telefono')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="id_area" class="form-label">Área</label>
                        <select id="id_area" name="id_area" class="form-select @error('id_area') is-invalid @enderror">
                            <option value="">Sin asignar</option>
                            @foreach($areas as $area)
                                <option value="{{ $area->id }}" @selected((int) old('id_area', $empleado?->id_area) === $area->id)>{{ $area->nombre }}</option>
                            @endforeach
                        </select>
                        @error('id_area')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="id_cargo" class="form-label">Cargo</label>
                        <select id="id_cargo" name="id_cargo" class="form-select @error('id_cargo') is-invalid @enderror">
                            <option value="">Sin asignar</option>
                            @foreach($cargos as $cargo)
                                <option value="{{ $cargo->id }}" @selected((int) old('id_cargo', $empleado?->id_cargo) === $cargo->id)>{{ $cargo->nombre }}</option>
                            @endforeach
                        </select>
                        @error('id_cargo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="id_sede" class="form-label">Sede</label>
                        <select id="id_sede" name="id_sede" class="form-select @error('id_sede') is-invalid @enderror">
                            <option value="">Sin asignar</option>
                            @foreach($sedes as $sede)
                                <option value="{{ $sede->id }}" @selected((int) old('id_sede', $empleado?->id_sede) === $sede->id)>{{ $sede->nombre }}</option>
                            @endforeach
                        </select>
                        @error('id_sede')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="id_proyecto" class="form-label">Proyecto</label>
                        <select id="id_proyecto" name="id_proyecto" class="form-select @error('id_proyecto') is-invalid @enderror">
                            <option value="">Sin asignar</option>
                            @foreach($proyectos as $proyecto)
                                <option value="{{ $proyecto->id }}" @selected((int) old('id_proyecto', $empleado?->id_proyecto) === $proyecto->id)>{{ $proyecto->nombre }}</option>
                            @endforeach
                        </select>
                        @error('id_proyecto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <button type="submit" class="btn btn-aciel">Guardar</button>
                <a href="{{ $editando ? route('empleados.show', $empleado) : route('empleados.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
