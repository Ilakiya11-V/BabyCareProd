<#
start-docker.ps1
Helper script to start the Docker Compose stack for the project.
Requires Docker Desktop installed and `docker` available in PATH.
Usage: Open PowerShell and run this script from the project folder.
#>
param()

if (-not (Get-Command docker -ErrorAction SilentlyContinue)) {
    Write-Error 'Docker CLI not found. Please install Docker Desktop and ensure `docker` is in PATH.'
    exit 1
}

Set-Location $PSScriptRoot

Write-Host 'Starting Docker Compose stack (web + db + phpMyAdmin)...' -ForegroundColor Cyan
docker compose up -d

Write-Host 'Docker Compose started. Waiting for MySQL to become available...' -ForegroundColor Green

$waitScript = Join-Path $PSScriptRoot 'wait-for-mysql.ps1'
if (Test-Path $waitScript) {
    & $waitScript -Host '127.0.0.1' -Port 3306 -TimeoutSec 120
    if ($LASTEXITCODE -ne 0) {
        Write-Warning 'MySQL did not become ready in time. Check container logs with `docker compose logs db`.'
    }
} else {
    # Fallback: basic TCP test
    $tries = 0
    while ($tries -lt 60) {
        $res = Test-NetConnection -ComputerName '127.0.0.1' -Port 3306 -WarningAction SilentlyContinue
        if ($res -and $res.TcpTestSucceeded) { break }
        Start-Sleep -Seconds 2; $tries++
    }
}

Write-Host 'Services:' -ForegroundColor Green
docker compose ps

Start-Sleep -Seconds 1
Write-Host "Opening site and phpMyAdmin in your browser..."
Start-Process 'http://localhost:8080/index.html'
Start-Process 'http://localhost:8081'

Write-Host "If phpMyAdmin didn't load, use docker compose logs db to inspect database initialization." -ForegroundColor Yellow
