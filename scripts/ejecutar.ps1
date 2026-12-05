$ErrorActionPreference='Stop'
Set-Location (Split-Path -Parent $PSScriptRoot)
$php = if ($env:PHP_BINARY) { $env:PHP_BINARY } else { 'C:\Users\Silag\bin\php\php.exe' }
if (-not (Test-Path $php)) { $php = (Get-Command php -ErrorAction Stop).Source }
& $php artisan optimize
& $php artisan serve --host=127.0.0.1 --port=8000
