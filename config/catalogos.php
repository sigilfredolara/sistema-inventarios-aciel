<?php

use App\Models\Area;
use App\Models\Cargo;
use App\Models\Proyecto;
use App\Models\Sede;
use App\Models\Tecnico;
use App\Models\TipoActivo;

return [

    'areas' => [
        'modelo' => Area::class,
        'tabla' => 'areas',
        'titulo' => 'Áreas',
        'singular' => 'Área',
        'orden' => 'nombre',
        'buscar_en' => 'nombre',
        'columnas' => [
            ['campo' => 'nombre', 'titulo' => 'Nombre'],
        ],
        'campos' => [
            ['campo' => 'nombre', 'etiqueta' => 'Nombre del área', 'tipo' => 'text', 'requerido' => true, 'max' => 100, 'unico' => true],
        ],
    ],

    'cargos' => [
        'modelo' => Cargo::class,
        'tabla' => 'cargos',
        'titulo' => 'Cargos',
        'singular' => 'Cargo',
        'orden' => 'nombre',
        'buscar_en' => 'nombre',
        'columnas' => [
            ['campo' => 'nombre', 'titulo' => 'Nombre'],
        ],
        'campos' => [
            ['campo' => 'nombre', 'etiqueta' => 'Nombre del cargo', 'tipo' => 'text', 'requerido' => true, 'max' => 100, 'unico' => true],
        ],
    ],

    'sedes' => [
        'modelo' => Sede::class,
        'tabla' => 'sedes',
        'titulo' => 'Sedes',
        'singular' => 'Sede',
        'orden' => 'nombre',
        'buscar_en' => 'nombre',
        'columnas' => [
            ['campo' => 'nombre', 'titulo' => 'Nombre'],
            ['campo' => 'direccion', 'titulo' => 'Dirección'],
        ],
        'campos' => [
            ['campo' => 'nombre', 'etiqueta' => 'Nombre de la sede', 'tipo' => 'text', 'requerido' => true, 'max' => 100, 'unico' => true],
            ['campo' => 'direccion', 'etiqueta' => 'Dirección', 'tipo' => 'text', 'requerido' => false, 'max' => 200],
        ],
    ],

    'proyectos' => [
        'modelo' => Proyecto::class,
        'tabla' => 'proyectos',
        'titulo' => 'Proyectos',
        'singular' => 'Proyecto',
        'orden' => 'nombre',
        'buscar_en' => 'nombre',
        'columnas' => [
            ['campo' => 'nombre', 'titulo' => 'Nombre'],
        ],
        'campos' => [
            ['campo' => 'nombre', 'etiqueta' => 'Nombre del proyecto', 'tipo' => 'text', 'requerido' => true, 'max' => 100, 'unico' => true],
        ],
    ],

    'tipos-activo' => [
        'modelo' => TipoActivo::class,
        'tabla' => 'tipos_activo',
        'titulo' => 'Tipos de activo',
        'singular' => 'Tipo de activo',
        'orden' => 'nombre',
        'buscar_en' => 'nombre',
        'columnas' => [
            ['campo' => 'nombre', 'titulo' => 'Nombre'],
        ],
        'campos' => [
            ['campo' => 'nombre', 'etiqueta' => 'Nombre del tipo', 'tipo' => 'text', 'requerido' => true, 'max' => 100, 'unico' => true],
        ],
    ],

    'tecnicos' => [
        'modelo' => Tecnico::class,
        'tabla' => 'tecnicos',
        'titulo' => 'Técnicos',
        'singular' => 'Técnico',
        'orden' => 'nombre_completo',
        'buscar_en' => 'nombre_completo',
        'columnas' => [
            ['campo' => 'nombre_completo', 'titulo' => 'Nombre completo'],
            ['campo' => 'documento', 'titulo' => 'Documento'],
            ['campo' => 'empresa', 'titulo' => 'Empresa'],
        ],
        'campos' => [
            ['campo' => 'nombre_completo', 'etiqueta' => 'Nombre completo', 'tipo' => 'text', 'requerido' => true, 'max' => 200],
            ['campo' => 'documento', 'etiqueta' => 'Documento', 'tipo' => 'text', 'requerido' => false, 'max' => 50, 'unico' => true],
            ['campo' => 'email', 'etiqueta' => 'Correo electrónico', 'tipo' => 'email', 'requerido' => false, 'max' => 200],
            ['campo' => 'telefono', 'etiqueta' => 'Teléfono', 'tipo' => 'text', 'requerido' => false, 'max' => 50],
            ['campo' => 'empresa', 'etiqueta' => 'Empresa', 'tipo' => 'text', 'requerido' => false, 'max' => 200],
        ],
    ],

];
