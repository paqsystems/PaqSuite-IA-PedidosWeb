# Preflight frontend PedidosWeb — ejecutar ANTES de npm test / build / build:mobile
# Uso: .\scripts\dev\preflight-frontend.ps1
#      .\scripts\dev\preflight-frontend.ps1 -Repair   # intenta npm ci si Cloudsmith OK (cerrar Studio/emulador antes)

param([switch]$Repair)

$ErrorActionPreference = 'Continue'
$repoRoot = (Resolve-Path (Join-Path $PSScriptRoot '..\..')).Path
$frontend = Join-Path $repoRoot 'frontend'
$nm = Join-Path $frontend 'node_modules'

function Test-FrontendDependencyTree {
    $checks = [ordered]@{
        'node_modules'           = Test-Path $nm
        'vite'                   = Test-Path (Join-Path $nm 'vite\package.json')
        'vitest'                 = Test-Path (Join-Path $nm 'vitest\package.json')
        'vitest.bin'             = Test-Path (Join-Path $nm '.bin\vitest.cmd')
        '@paqsuite/react-core'   = Test-Path (Join-Path $nm '@paqsuite\react-core\package.json')
        'CLOUDSMITH_READ_TOKEN'  = [bool]$env:CLOUDSMITH_READ_TOKEN
    }
    return $checks
}

Write-Host "=== Preflight frontend ($frontend) ===" -ForegroundColor Cyan
$checks = Test-FrontendDependencyTree
$ok = $true
foreach ($key in $checks.Keys) {
    $mark = if ($checks[$key]) { 'OK' } else { 'FALTA'; $ok = $false }
    $color = if ($checks[$key]) { 'Green' } else { 'Red' }
    Write-Host ("  {0,-24} {1}" -f $key, $mark) -ForegroundColor $color
}

if ($ok) {
    Write-Host "`nListo: podés usar npm test / npm run build / npm run build:mobile" -ForegroundColor Green
    exit 0
}

Write-Host "`nÁrbol npm incompleto o token faltante. No ejecutes test/build hasta reparar." -ForegroundColor Yellow
Write-Host @"

Reparación habitual (PowerShell fuera de Cursor; Android Studio y emulador CERRADOS):
  cd '$frontend'
  Remove-Item -Recurse -Force node_modules
  npm ci

Si Remove-Item falla con Access denied:
  1. Cerrar Cursor y Android Studio por completo
  2. Reiniciar Windows, o terminal como Administrador
  3. Repetir Remove-Item + npm ci

"@

if (-not $Repair) {
    exit 1
}

if (-not $env:CLOUDSMITH_READ_TOKEN) {
    Write-Host "Repair abortado: definir CLOUDSMITH_READ_TOKEN y reabrir terminal." -ForegroundColor Red
    exit 1
}

Push-Location $frontend
try {
    Write-Host "Ejecutando npm ci..." -ForegroundColor Cyan
    npm ci --no-fund --no-audit
    if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }
    $checks2 = Test-FrontendDependencyTree
    if (-not $checks2['vite'] -or -not $checks2['vitest']) {
        Write-Host "npm ci terminó pero vite/vitest siguen faltando." -ForegroundColor Red
        exit 1
    }
    Write-Host "Repair OK." -ForegroundColor Green
    exit 0
} finally {
    Pop-Location
}