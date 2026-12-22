# Tests frontend en %TEMP% (Vitest + Playwright CC41) si npm ci en frontend\ falla por EPERM.
param(
    [switch] $SkipE2e,
    [string] $TempRoot = (Join-Path $env:TEMP 'pedidosweb-e2e-cc41')
)

$ErrorActionPreference = 'Stop'
$RepoRoot = Resolve-Path (Join-Path $PSScriptRoot '..\..')
$Frontend = Join-Path $RepoRoot 'frontend'

if (-not $env:CLOUDSMITH_READ_TOKEN) {
    Write-Host 'Falta CLOUDSMITH_READ_TOKEN.' -ForegroundColor Red
    exit 1
}

Write-Host "Sincronizando $Frontend → $TempRoot …"
if (-not (Test-Path $TempRoot)) {
    New-Item -ItemType Directory -Path $TempRoot | Out-Null
}
robocopy $Frontend $TempRoot /E /XD node_modules dist 'android\app\build' 'android\.gradle' /NFL /NDL /NJH /NJS /nc /ns /np | Out-Null

Push-Location $TempRoot
try {
    if (-not (Test-Path 'node_modules\vitest')) {
        Write-Host 'npm ci…'
        npm ci --no-fund
    }
    Write-Host 'Vitest mobileApiUrlMigration…'
    npm test -- mobileApiUrlMigration
    if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

    if (-not $SkipE2e) {
        Write-Host 'Playwright CC41 (usa npm run, no el CLI global de .NET)…'
        npx playwright install chromium 2>$null
        npm run test:e2e:cc41
        if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }
    }
}
finally {
    Pop-Location
}

Write-Host 'Tests OK en copia temporal.' -ForegroundColor Green