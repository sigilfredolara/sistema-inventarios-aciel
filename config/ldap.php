<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Autenticación contra Active Directory / LDAP
    |--------------------------------------------------------------------------
    |
    | La aplicación se autentica con PHP LDAP directamente. El usuario de
    | servicio solo se usa para localizar la cuenta; la contraseña del usuario
    | se valida con un segundo bind.
    |
    */

    'enabled' => (bool) env('LDAP_ENABLED', false),

    'host' => env('LDAP_HOST', ''),

    'port' => (int) env('LDAP_PORT', 389),

    // Valores admitidos: "", "tls" o "ssl".
    'encryption' => env('LDAP_ENCRYPTION', ''),

    'base_dn' => env('LDAP_BASE_DN', ''),

    'service_user' => env('LDAP_USERNAME', ''),

    'service_password' => env('LDAP_PASSWORD', ''),

    // Sufijo opcional para el bind del usuario, por ejemplo "@aciel.local".
    'account_suffix' => env('LDAP_ACCOUNT_SUFFIX', ''),

    // Perfil asignado según el grupo de AD al que pertenece el usuario.
    // 1 = Administrador, 2 = Operador, 3 = Consulta.
    'groups' => [
        1 => env('LDAP_GROUP_ADMIN', ''),
        2 => env('LDAP_GROUP_OPERADOR', ''),
        3 => env('LDAP_GROUP_CONSULTA', ''),
    ],

    'default_perfil' => (int) env('LDAP_DEFAULT_PERFIL', 3),

    // Permite iniciar sesión con la contraseña local (solo desarrollo).
    'local_login' => (bool) env('AUTH_LOCAL_LOGIN', env('APP_ENV') === 'local'),

];
