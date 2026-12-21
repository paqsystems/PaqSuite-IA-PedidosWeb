# Compila PedidosWeb mobile en %TEMP% cuando frontend\node_modules da EPERM (Windows).
# Uso:
#   .\scripts\dev\mobile-build-via-temp.ps1
#   .\scripts\dev\mobile-build-via-temp.ps1 -InstallOnEmulator
# Requiere: CLOUDSMITH_READ_TOKEN, frontend\.env.mobile (VITE_DEVEXPRESS_LICENSE_KEY entre comillas dobles + URLs Forge)

param(
    [switch] $InstallOnEmulator,
    [string] $TempRoot = (Join-Path $env:TEMP 'pedidosweb-mobile-build')
)

$ErrorActionPreference = 'Stop'
$RepoRoot = Resolve-Path (Join-Path $PSScriptRoot '..\..')
$Frontend = Join-Path $RepoRoot 'frontend'
$EnvMobile = Join-Path $Frontend '.env.mobile'

if (-not $env:CLOUDSMITH_READ_TOKEN) {
    Write-Host 'Falta CLOUDSMITH_READ_TOKEN (variable de usuario Windows). Reiniciá terminal tras definirla.' -ForegroundColor Red
    exit 1
}

if (-not (Test-Path $EnvMobile)) {
    Write-Host "Falta $EnvMobile — copiá .env.mobile.example y completá VITE_DEVEXTREME_LICENSE_KEY." -ForegroundColor Red
    exit 1
}

Write-Host "Copiando frontend a $TempRoot (sin node_modules/dist)…"
if (-not (Test-Path $TempRoot)) {
    New-Item -ItemType Directory -Path $TempRoot | Out-Null
}
robocopy $Frontend $TempRoot /E /XD node_modules dist 'android\app\build' 'android\.gradle' /NFL /NDL /NJH /NJS /nc /ns /np | Out-Null
if ($LASTEXITCODE -ge 8) { throw "robocopy falló: $LASTEXITCODE" }

Copy-Item $EnvMobile (Join-Path $TempRoot '.env.mobile') -Force

Push-Location $TempRoot
try {
    Write-Host 'npm ci en copia temporal…'
    npm ci --no-fund
    if ($LASTEXITCODE -ne 0) { throw 'npm ci falló' }

    Write-Host 'npm run build:mobile (prebuild:mobile + vite)…'
    npm run build:mobile
    if ($LASTEXITCODE -ne 0) { throw 'build:mobile falló' }

    Write-Host 'npx cap sync android…'
    npx cap sync android
    if ($LASTEXITCODE -ne 0) { throw 'cap sync falló' }
}
finally {
    Pop-Location
}

Write-Host 'Copiando artefactos al repo (dist + assets Android)…'
robocopy (Join-Path $TempRoot 'dist') (Join-Path $Frontend 'dist') /MIR /NFL /NDL /NJH /NJS /nc /ns /np | Out-Null
robocopy (Join-Path $TempRoot 'android\app\src\main\assets') (Join-Path $Frontend 'android\app\src\main\assets') /E /NFL /NDL /NJH /NJS /nc /ns /np | Out-Null

Write-Host 'Listo: dist/ y android assets actualizados en el repo.' -ForegroundColor Green
Write-Host 'Siguiente: abrí frontend\android en Android Studio y Run ▶, o ejecutá con -InstallOnEmulator.' -ForegroundColor Cyan

if ($InstallOnEmulator) {
    $adb = Get-Command adb -ErrorAction SilentlyContinue
    if (-not $adb) {
        Write-Host 'adb no está en PATH. Agregá Android SDK platform-tools.' -ForegroundColor Yellow
        exit 1
    }
    $devices = & adb devices | Select-String 'device$'
    if (-not $devices) {
        Write-Host 'No hay emulador/dispositivo. Encendé un AVD en Device Manager y repetí.' -ForegroundColor Yellow
        exit 1
    }
    # Gradle resuelve Capacitor vía ../node_modules — compilar desde la copia TEMP, no el repo roto.
    Push-Location (Join-Path $TempRoot 'android')
    try {
        Write-Host 'gradlew installDebug (desde copia TEMP)…'
        & .\gradlew.bat installDebug
        if ($LASTEXITCODE -ne 0) { throw 'installDebug falló' }
        Write-Host 'APK instalado en el emulador.' -ForegroundColor Green
    }
    finally {
        Pop-Location
    }
}