$ErrorActionPreference = 'Stop'

$projectRoot = Split-Path -Parent $PSScriptRoot
$artisanPath = Join-Path $projectRoot 'artisan'
$pidPath = Join-Path $projectRoot 'storage\app\queue-worker.pid'

if (-not (Test-Path $artisanPath)) {
    throw "Could not find artisan at $artisanPath"
}

$phpCommand = Get-Command php -ErrorAction SilentlyContinue

if (-not $phpCommand) {
    throw 'Could not find php on PATH.'
}

$phpPath = $phpCommand.Source
if (Test-Path $pidPath) {
    $existingPid = (Get-Content $pidPath -ErrorAction SilentlyContinue | Select-Object -First 1).Trim()

    if ($existingPid -match '^\d+$') {
        Write-Output "Queue worker already marked as running (PID: $existingPid). If this is stale, delete storage\\app\\queue-worker.pid and run again."
        exit 0
    }
}

if (-not (Test-Path (Split-Path -Parent $pidPath))) {
    New-Item -ItemType Directory -Path (Split-Path -Parent $pidPath) -Force | Out-Null
}

$escapedProjectRoot = $projectRoot.Replace("'", "''")
$escapedPhpPath = $phpPath.Replace("'", "''")
$workerCommand = "Set-Location '$escapedProjectRoot'; & '$escapedPhpPath' artisan queue:work --tries=1 --timeout=0"

$process = Start-Process `
    -FilePath 'powershell.exe' `
    -ArgumentList @('-NoExit', '-ExecutionPolicy', 'Bypass', '-Command', $workerCommand) `
    -WindowStyle Minimized `
    -PassThru

Start-Sleep -Seconds 2

if ($process.HasExited) {
    throw 'Queue worker exited immediately.'
}

Set-Content -Path $pidPath -Value $process.Id
Write-Output "Queue worker started (PID: $($process.Id))."
