# Regenera db/script.sql con el dump actual de la base `biotour`.
# Uso:  ./db/exportar.ps1
# Requiere MySQL/MariaDB corriendo (XAMPP, Laragon, etc.).

$ErrorActionPreference = 'Stop'
$raiz   = Split-Path -Parent $PSScriptRoot
$salida = Join-Path $PSScriptRoot 'script.sql'

# Ubicaciones habituales de mysqldump/mariadb-dump; cae a PATH si no las encuentra.
$cands = @(
    'C:\xampp\mysql\bin\mysqldump.exe',
    'C:\xampp\mysql\bin\mariadb-dump.exe',
    "$env:ProgramFiles\MariaDB*\bin\mariadb-dump.exe",
    "$env:ProgramFiles\MySQL\*\bin\mysqldump.exe"
)
$dump = $null
foreach ($c in $cands) {
    $r = Get-ChildItem $c -ErrorAction SilentlyContinue | Select-Object -First 1
    if ($r) { $dump = $r.FullName; break }
}
if (-not $dump) {
    $cmd = Get-Command mysqldump -ErrorAction SilentlyContinue
    if ($cmd) { $dump = $cmd.Source }
}
if (-not $dump) { throw "No se encontró mysqldump/mariadb-dump. Ajusta la ruta en db/exportar.ps1." }

& $dump -h 127.0.0.1 -P 3306 -u root `
    --default-character-set=utf8mb4 --add-drop-table --skip-dump-date `
    --single-transaction --databases biotour | Out-File -FilePath $salida -Encoding utf8

Write-Host "Dump actualizado en $salida"
