$ErrorActionPreference='Stop'
Set-Location (Split-Path -Parent $PSScriptRoot)
$php = if ($env:PHP_BINARY) { $env:PHP_BINARY } else { 'C:\Users\Silag\bin\php\php.exe' }
& $php artisan config:clear
& $php artisan test
& $php vendor\bin\pint --test
