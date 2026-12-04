@extends('layouts.app')

@section('titulo', ($registro ? 'Editar ' : 'Nuevo ').mb_strtolower($config['singular']))

@section('contenido')
    @php
        $editando = $registro !== null;
        $accion = $editando ? url($recurso.'/'.$registro->id) : url($recurso);
    @endphp

    <div class="card shadow-sm" style="max-width: 720px;">
        <div class="card-header bg-aciel-primary text-white">
            <h5 class="mb-0">{{ $editando ? 'Editar' : 'Nuevo' }} {{ mb_strtolower($config['singular']) }}</h5>
        </div>
        <form method="POST" action="{{ $accion }}">
            @csrf
            <div class="card-body">
                <div class="row g-3">
                    @foreach($config['campos'] as $campo)
                        <div class="{{ in_array($campo['campo'], ['direccion'], true) ? 'col-12' : 'col-12' }}">
                            <label for="{{ $campo['campo'] }}" class="form-label">
                                {{ $campo['etiqueta'] }}
                                @if(! empty($campo['requerido']))<span class="text-danger">*</span>@endif
                            </label>
                            <input type="{{ $campo['tipo'] ?? 'text' }}"
                                   id="{{ $campo['campo'] }}"
                                   name="{{ $campo['campo'] }}"
                                   value="{{ old($campo['campo'], $registro?->{$campo['campo']}) }}"
                                   maxlength="{{ $campo['max'] ?? 255 }}"
                                   class="form-control @error($campo['campo']) is-invalid @enderror"
                                   @if(! empty($campo['requerido'])) required @endif>
                            @error($campo['campo'])
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach

                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input type="hidden" name="activo" value="0">
                            <input type="checkbox"
                                   id="activo"
                                   name="activo"
                                   value="1"
                                   class="form-check-input"
                                   @checked(old('activo', $registro?->activo ?? true))>
                            <label for="activo" class="form-check-label">Registro activo</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <button type="submit" class="btn btn-aciel">Guardar</button>
                <a href="{{ url($recurso) }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
