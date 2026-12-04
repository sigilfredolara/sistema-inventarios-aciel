@if(session('exito'))
    <div class="alert alert-success alert-dismissible border-0 shadow-sm">
        {{ session('exito') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger border-0 shadow-sm">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm">
        <strong>Revise el formulario:</strong>
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
