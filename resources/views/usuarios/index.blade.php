@extends('layouts.app')

@section('titulo', 'Usuarios')

@section('contenido')
    <div class="card shadow-sm">
        <div class="card-header bg-aciel-primary text-white">
            <h5 class="mb-0">Usuarios del sistema</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Usuario</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Grupo AD</th>
                        <th>Último acceso</th>
                        <th class="text-center">Acciones</th>
                        <th style="min-width: 320px;">Perfil y estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usuario)
                        <tr>
                            <td class="fw-semibold">
                                {{ $usuario->sam_account_name }}
                                @if($usuario->id === auth()->id())
                                    <span class="badge bg-aciel">Usted</span>
                                @endif
                            </td>
                            <td>{{ $usuario->nombre_completo ?: '—' }}</td>
                            <td class="small text-break">{{ $usuario->email ?: '—' }}</td>
                            <td class="small">{{ $usuario->grupo_ad ?: '—' }}</td>
                            <td class="small">{{ $usuario->ultimo_acceso?->format('d/m/Y H:i') ?: 'Nunca' }}</td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $usuario->auditoria_logs_count }}</span>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('usuarios.perfil', $usuario) }}" class="row g-2 align-items-center">
                                    @csrf
                                    <div class="col-5">
                                        <select name="id_perfil" class="form-select form-select-sm">
                                            @foreach($perfiles as $perfil)
                                                <option value="{{ $perfil->id }}" @selected((int) $usuario->id_perfil === $perfil->id)>{{ $perfil->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        @if($usuario->id === auth()->id())
                                            <input type="hidden" name="activo" value="1">
                                            <span class="badge bg-success">Activo</span>
                                        @else
                                            <div class="form-check form-switch mb-0">
                                                <input type="hidden" name="activo" value="0">
                                                <input type="checkbox" id="activo-{{ $usuario->id }}" name="activo" value="1"
                                                       class="form-check-input" @checked($usuario->activo)>
                                                <label for="activo-{{ $usuario->id }}" class="form-check-label small">Activo</label>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-3">
                                        <button type="submit" class="btn btn-sm btn-aciel w-100">Guardar</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No hay usuarios registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($usuarios->hasPages())
            <div class="card-body border-top">
                {{ $usuarios->links() }}
            </div>
        @endif
    </div>
@endsection
