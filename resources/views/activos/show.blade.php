@extends('layouts.app')

@section('titulo', 'Activo: '.$activo->numero_placa)

@section('contenido')
    @php
        $fotoPrincipal = $activo->fotos->firstWhere('es_principal', true) ?? $activo->fotos->first();
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <span class="badge bg-{{ $activo->colorEstado() }} fs-6">{{ $activo->etiquetaEstado() }}</span>
            <span class="text-muted ms-2">{{ $activo->tipo?->nombre }}</span>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('activos.index') }}" class="btn btn-outline-secondary btn-sm">Volver</a>
            @if(auth()->user()->puedeEscribir())
                <a href="{{ route('activos.edit', $activo) }}" class="btn btn-aciel btn-sm">Editar</a>
                @include('partials.confirmar', [
                    'accion' => route('activos.destroy', $activo),
                    'mensaje' => '¿Confirma dar de baja este activo?',
                    'etiqueta' => 'Dar de baja',
                    'boton' => 'Sí, dar de baja',
                ])
            @endif
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-aciel-primary text-white">
                    <h5 class="mb-0">Fotografía</h5>
                </div>
                <div class="card-body">
                    @if($fotoPrincipal)
                        <img src="{{ asset($fotoPrincipal->ruta) }}" alt="{{ $fotoPrincipal->descripcion ?: $activo->numero_placa }}" class="foto-principal mb-2">
                        <p class="text-muted small mb-0">{{ $fotoPrincipal->descripcion ?: $fotoPrincipal->nombre_original }}</p>
                    @else
                        <div class="foto-vacia">Sin fotografía registrada</div>
                    @endif

                    @if(auth()->user()->puedeEscribir())
                        <hr>
                        <form method="POST" action="{{ route('activos.fotos.store', $activo) }}" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-2">
                                <label for="foto" class="form-label small">Agregar fotografía</label>
                                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" required
                                       class="form-control form-control-sm @error('foto') is-invalid @enderror">
                                @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-2">
                                <input type="text" name="descripcion" maxlength="200" class="form-control form-control-sm" placeholder="Descripción (opcional)">
                            </div>
                            <div class="form-check form-switch mb-2">
                                <input type="hidden" name="es_principal" value="0">
                                <input type="checkbox" id="es_principal" name="es_principal" value="1" class="form-check-input">
                                <label for="es_principal" class="form-check-label small">Marcar como principal</label>
                            </div>
                            <button type="submit" class="btn btn-sm btn-aciel">Subir fotografía</button>
                        </form>
                    @endif
                </div>
            </div>

            @if($activo->fotos->count() > 1)
                <div class="card shadow-sm">
                    <div class="card-header bg-aciel-primary text-white">
                        <h5 class="mb-0">Galería ({{ $activo->fotos->count() }})</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-2">
                            @foreach($activo->fotos as $foto)
                                <div class="col-4">
                                    <img src="{{ asset($foto->ruta) }}" alt="{{ $foto->nombre_original }}" class="foto-miniatura mb-1">
                                    @if($foto->es_principal)
                                        <span class="badge bg-success w-100">Principal</span>
                                    @elseif(auth()->user()->puedeEscribir())
                                        <form method="POST" action="{{ route('activos.fotos.principal', [$activo, $foto]) }}" class="d-grid">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">Principal</button>
                                        </form>
                                    @endif
                                    @if(auth()->user()->puedeEscribir())
                                        <div class="mt-1">
                                            @include('partials.confirmar', [
                                                'accion' => route('activos.fotos.destroy', [$activo, $foto]),
                                                'mensaje' => '¿Eliminar esta fotografía?',
                                                'etiqueta' => 'Eliminar',
                                                'boton' => 'Sí, eliminar',
                                            ])
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-aciel-primary text-white">
                    <h5 class="mb-0">Información del activo</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3 small">
                        <div class="col-sm-6"><span class="text-muted d-block">Placa</span><strong>{{ $activo->numero_placa }}</strong></div>
                        <div class="col-sm-6"><span class="text-muted d-block">Serial</span><strong>{{ $activo->serial }}</strong></div>
                        <div class="col-sm-6"><span class="text-muted d-block">Marca</span>{{ $activo->marca ?: '—' }}</div>
                        <div class="col-sm-6"><span class="text-muted d-block">Modelo</span>{{ $activo->modelo ?: '—' }}</div>
                        <div class="col-sm-6"><span class="text-muted d-block">Tipo</span>{{ $activo->tipo?->nombre ?: '—' }}</div>
                        <div class="col-sm-6"><span class="text-muted d-block">Ubicación física</span>{{ $activo->ubicacion_fisica ?: '—' }}</div>
                        <div class="col-sm-6"><span class="text-muted d-block">Fecha de compra</span>{{ $activo->fecha_compra?->format('d/m/Y') ?: '—' }}</div>
                        <div class="col-sm-6">
                            <span class="text-muted d-block">Fin de garantía</span>
                            @if($activo->fecha_fin_garantia)
                                {{ $activo->fecha_fin_garantia->format('d/m/Y') }}
                                @if($activo->fecha_fin_garantia->isPast())
                                    <span class="badge bg-danger ms-1">Vencida</span>
                                @elseif($activo->fecha_fin_garantia->lessThanOrEqualTo(now()->addMonths(2)))
                                    <span class="badge bg-warning text-dark ms-1">Por vencer</span>
                                @endif
                            @else
                                —
                            @endif
                        </div>
                        <div class="col-sm-6"><span class="text-muted d-block">Valor</span>{{ $activo->valor !== null ? '$'.number_format((float) $activo->valor, 0, ',', '.') : '—' }}</div>
                        <div class="col-sm-6">
                            <span class="text-muted d-block">Asignado a</span>
                            @if($activo->empleadoAsignado)
                                <a href="{{ route('empleados.show', $activo->empleadoAsignado) }}">{{ $activo->empleadoAsignado->nombre_completo }}</a>
                            @else
                                Sin asignar
                            @endif
                        </div>
                        @if($activo->observaciones)
                            <div class="col-12"><span class="text-muted d-block">Observaciones</span>{{ $activo->observaciones }}</div>
                        @endif
                    </div>

                    @if($activo->procesador || $activo->memoria_ram || $activo->disco_duro || $activo->sistema_operativo || $activo->mac || $activo->paquete_office || $activo->antivirus)
                        <hr>
                        <h6 class="fw-bold text-aciel-primary">Especificaciones técnicas</h6>
                        <div class="row g-3 small">
                            <div class="col-sm-6"><span class="text-muted d-block">Procesador</span>{{ $activo->procesador ?: '—' }}</div>
                            <div class="col-sm-6"><span class="text-muted d-block">Memoria RAM</span>{{ $activo->memoria_ram ?: '—' }}</div>
                            <div class="col-sm-6"><span class="text-muted d-block">Disco duro</span>{{ $activo->disco_duro ?: '—' }}</div>
                            <div class="col-sm-6"><span class="text-muted d-block">Sistema operativo</span>{{ $activo->sistema_operativo ?: '—' }}</div>
                            <div class="col-sm-6"><span class="text-muted d-block">MAC</span>{{ $activo->mac ?: '—' }}</div>
                            <div class="col-sm-6"><span class="text-muted d-block">Office</span>{{ $activo->paquete_office ?: '—' }}</div>
                            <div class="col-sm-6"><span class="text-muted d-block">Antivirus</span>{{ $activo->antivirus ?: '—' }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-aciel-primary text-white">
                    <h5 class="mb-0">Línea de tiempo</h5>
                </div>
                <div class="card-body">
                    @if($timeline->isNotEmpty())
                        <div class="timeline">
                            @foreach($timeline as $evento)
                                <div class="timeline-item">
                                    <span class="timeline-punto bg-{{ $evento['color'] }}"></span>
                                    <div class="timeline-fecha">
                                        {{ $evento['fecha'] instanceof \Carbon\CarbonInterface ? $evento['fecha']->format('d/m/Y') : \Illuminate\Support\Carbon::parse($evento['fecha'])->format('d/m/Y') }}
                                        &middot; {{ $evento['tipo'] }}
                                    </div>
                                    <div class="timeline-descripcion">{{ $evento['descripcion'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">Sin movimientos registrados.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
