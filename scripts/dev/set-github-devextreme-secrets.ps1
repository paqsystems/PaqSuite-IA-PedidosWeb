# Uso local: genera LCP desde frontend/src/generated/devextremeRuntimeLicense.ts y actualiza secrets GitHub.
# No imprime la clave.
$ErrorActionPreference = 'Stop'
$repoRoot = Resolve-Path (Join-Path $PSScriptRoot '..\..')
$licenseFile = Join-Path $repoRoot 'frontend\src\generated\devextremeRuntimeLicense.ts'
if (-not (Test-Path $licenseFile)) {
  Write-Error "Falta $licenseFile — corré npm run build en frontend/ primero."
}
$raw = Get-Content -Raw $licenseFile
if ($raw -notmatch 'devextremeRuntimeLicenseKey = "([^"]+)"') {
  Write-Error 'No se pudo parsear la clave LCP del archivo generado.'
}
$key = $Matches[1]
if ($key.Length -lt 340) {
  Write-Error "LCP inválida (len=$($key.Length))."
}
$tmp = Join-Path $env:TEMP "pedidosweb-lcp-secret-$PID.tmp"
try {
  [System.IO.File]::WriteAllText($tmp, $key)
  Get-Content -Raw $tmp | gh secret set VITE_DEVEXPRESS_LICENSE_KEY --repo paqsystems/PaqSuite-IA-PedidosWeb
  Get-Content -Raw $tmp | gh secret set VITE_DEVEXTREME_LICENSE --repo paqsystems/PaqSuite-IA-PedidosWeb
  Write-Host "Secrets GitHub actualizados (LCP len=$($key.Length))."
}
finally {
  if (Test-Path $tmp) {
    Remove-Item -Force $tmp
  }
}