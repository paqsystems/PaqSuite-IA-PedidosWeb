# Reparación parcial de frontend/node_modules cuando npm ci falla con EPERM (@capacitor).
# Uso: .\scripts\dev\repair-frontend-node-modules.ps1
# Requiere: CLOUDSMITH_READ_TOKEN en el entorno del usuario.

param(
    [switch]$FullCiInRepairDir
)

$ErrorActionPreference = 'Stop'
$repoRoot = (Resolve-Path (Join-Path $PSScriptRoot '..\..')).Path
$frontend = Join-Path $repoRoot 'frontend'
$repairRoot = Join-Path $env:LOCALAPPDATA 'PaqSuitePedidosWeb-fe-nm'
$repairNm = Join-Path $repairRoot 'node_modules'
$destNm = Join-Path $frontend 'node_modules'

if (-not $env:CLOUDSMITH_READ_TOKEN) {
    Write-Host 'Falta CLOUDSMITH_READ_TOKEN (variable de usuario Windows). Reabrí la terminal tras definirla.' -ForegroundColor Red
    exit 1
}

New-Item -ItemType Directory -Force -Path $repairRoot | Out-Null
foreach ($file in @('package.json', 'package-lock.json', '.npmrc')) {
    Copy-Item -Force (Join-Path $frontend $file) (Join-Path $repairRoot $file)
}

Push-Location $repairRoot
try {
    Write-Host "npm ci en $repairRoot ..." -ForegroundColor Cyan
    npm ci --no-fund --no-audit
    if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }
} finally {
    Pop-Location
}

Write-Host 'Fusionando árbol reparado hacia frontend/node_modules (puede advertir en @capacitor bloqueado)...' -ForegroundColor Cyan
robocopy $repairNm $destNm /E /COPY:DAT /R:2 /W:2 /NFL /NDL /NJH /NJS /NC /NS /NP | Out-Null
# robocopy: 0-7 = OK
if ($LASTEXITCODE -ge 8) {
    Write-Host "robocopy falló con código $LASTEXITCODE" -ForegroundColor Red
    exit $LASTEXITCODE
}

& (Join-Path $repoRoot 'scripts\dev\preflight-frontend.ps1')
$preflightCode = $LASTEXITCODE

if ($preflightCode -ne 0) {
    exit $preflightCode
}

Write-Host @"

Si npm run build falla en @capacitor/*: la carpeta node_modules\@capacitor sigue bloqueada por Windows.
Cierre Cursor, Android Studio y emuladores; luego en PowerShell externo:

  cd '$frontend'
  Remove-Item -Recurse -Force node_modules
  npm ci

Copia sana de respaldo: $repairRoot

"@ -ForegroundColor Yellow

if ($FullCiInRepairDir) {
    Write-Host 'Modo -FullCiInRepairDir: usar ese directorio solo como referencia; no sustituye node_modules del proyecto.' -ForegroundColor DarkGray
}

exit 0