<?php

namespace App\Services;

use LDAP\Connection;

class LdapService
{
    public function habilitado(): bool
    {
        return (bool) config('ldap.enabled') && extension_loaded('ldap');
    }

    /**
     * Valida las credenciales contra Active Directory y devuelve los datos
     * necesarios para crear o actualizar el usuario local.
     *
     * @return array{sam_account_name: string, nombre_completo: string, email: ?string, grupo_ad: ?string, id_perfil: int}|null
     */
    public function autenticar(string $usuario, string $password): ?array
    {
        if (! $this->habilitado() || $password === '' || $usuario === '') {
            return null;
        }

        $conexion = $this->conectar();

        if (! $conexion) {
            return null;
        }

        try {
            if (! @ldap_bind($conexion, $this->usuarioServicio(), (string) config('ldap.service_password'))) {
                return null;
            }

            $filtro = sprintf(
                '(&(objectClass=user)(sAMAccountName=%s))',
                $this->escapar($usuario)
            );

            $busqueda = @ldap_search(
                $conexion,
                (string) config('ldap.base_dn'),
                $filtro,
                ['samaccountname', 'displayname', 'mail', 'memberof']
            );

            if (! $busqueda) {
                return null;
            }

            $entradas = ldap_get_entries($conexion, $busqueda);

            if (($entradas['count'] ?? 0) < 1) {
                return null;
            }

            $entrada = $entradas[0];

            // Segundo bind con las credenciales del usuario para validar la contraseña.
            $conexionUsuario = $this->conectar();

            if (! $conexionUsuario) {
                return null;
            }

            $dn = $entrada['dn'];
            $credencial = config('ldap.account_suffix')
                ? $usuario.'@'.ltrim((string) config('ldap.account_suffix'), '@')
                : $dn;

            $valido = @ldap_bind($conexionUsuario, $credencial, $password);

            if (! $valido) {
                // Algunos directorios solo aceptan el DN para el bind.
                $valido = @ldap_bind($conexionUsuario, $dn, $password);
            }

            ldap_unbind($conexionUsuario);

            if (! $valido) {
                return null;
            }

            $grupos = $this->extraerGrupos($entrada['memberof'] ?? []);

            return [
                'sam_account_name' => $this->valor($entrada, 'samaccountname') ?? $usuario,
                'nombre_completo' => $this->valor($entrada, 'displayname') ?? $usuario,
                'email' => $this->valor($entrada, 'mail'),
                'grupo_ad' => $grupos ? implode(';', $grupos) : null,
                'id_perfil' => $this->perfilDesdeGrupos($grupos),
            ];
        } finally {
            @ldap_unbind($conexion);
        }
    }

    /**
     * @return Connection|false
     */
    private function conectar()
    {
        $host = (string) config('ldap.host');
        $puerto = (int) config('ldap.port', 389);
        $cifrado = (string) config('ldap.encryption');

        if ($host === '') {
            return false;
        }

        $esquema = $cifrado === 'ssl' ? 'ldaps' : 'ldap';
        $conexion = @ldap_connect("{$esquema}://{$host}:{$puerto}");

        if (! $conexion) {
            return false;
        }

        ldap_set_option($conexion, LDAP_OPT_PROTOCOL_VERSION, 3);
        ldap_set_option($conexion, LDAP_OPT_REFERRALS, 0);

        if ($cifrado === 'tls') {
            if (! @ldap_start_tls($conexion)) {
                return false;
            }
        }

        return $conexion;
    }

    private function usuarioServicio(): string
    {
        $usuario = (string) config('ldap.service_user');

        if (str_contains($usuario, '=')) {
            return $usuario;
        }

        if (config('ldap.account_suffix')) {
            return $usuario.'@'.ltrim((string) config('ldap.account_suffix'), '@');
        }

        $baseDn = (string) config('ldap.base_dn');

        if ($baseDn !== '') {
            $partes = [];

            foreach (explode(',', $baseDn) as $parte) {
                if (stripos(trim($parte), 'DC=') === 0) {
                    $partes[] = substr(trim($parte), 3);
                }
            }

            if ($partes) {
                return $usuario.'@'.implode('.', $partes);
            }
        }

        return $usuario;
    }

    /** @param array<int|string, mixed> $memberOf */
    private function extraerGrupos(array $memberOf): array
    {
        $grupos = [];

        foreach ($memberOf as $clave => $valor) {
            if ($clave === 'count' || ! is_string($valor)) {
                continue;
            }

            if (preg_match('/^CN=([^,]+)/i', $valor, $coincidencia)) {
                $grupos[] = $coincidencia[1];
            }
        }

        return $grupos;
    }

    /** @param array<int, string> $grupos */
    private function perfilDesdeGrupos(array $grupos): int
    {
        foreach (config('ldap.groups', []) as $idPerfil => $nombreGrupo) {
            if (! is_string($nombreGrupo) || $nombreGrupo === '') {
                continue;
            }

            foreach ($grupos as $grupo) {
                if (strcasecmp($grupo, $nombreGrupo) === 0) {
                    return (int) $idPerfil;
                }
            }
        }

        return (int) config('ldap.default_perfil', 3);
    }

    /** @param array<int|string, mixed> $entrada */
    private function valor(array $entrada, string $clave): ?string
    {
        $valor = $entrada[$clave][0] ?? null;

        return is_string($valor) && $valor !== '' ? $valor : null;
    }

    private function escapar(string $valor): string
    {
        return ldap_escape($valor, '', LDAP_ESCAPE_FILTER);
    }
}
