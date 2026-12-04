@php
    $accion = $accion ?? '#';
    $etiqueta = $etiqueta ?? 'Desactivar';
    $mensaje = $mensaje ?? '¿Confirma que desea desactivar este registro? El histórico se conservará.';
    $boton = $boton ?? 'Sí, desactivar';
@endphp

<details class="confirmar">
    <summary>{{ $etiqueta }}</summary>
    <div class="confirmar-panel">
        <p>{{ $mensaje }}</p>
        <form method="POST" action="{{ $accion }}">
            @csrf
            <button type="submit" class="btn btn-sm btn-danger">{{ $boton }}</button>
        </form>
    </div>
</details>
