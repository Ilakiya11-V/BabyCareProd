<#
Start-php-elevated.ps1
Runs the portable `php.exe` from the project root as Administrator
Usage: Right-click -> Run with PowerShell, or run this script directly.
#>
param(
    [int]$Port = 8000
)

$phpExe = Join-Path $PSScriptRoot 'php.exe'
$bindHost = '127.0.0.1'
$bindPort = $Port

function Ensure-RunAsAdmin {
    $current = New-Object Security.Principal.WindowsPrincipal([Security.Principal.WindowsIdentity]::GetCurrent())
    if (-not $current.IsInRole([Security.Principal.WindowsBuiltInRole]::Administrator)) {
        Write-Host 'Relaunching script as Administrator...' -ForegroundColor Yellow
        Start-Process -FilePath powershell -ArgumentList "-NoProfile -ExecutionPolicy Bypass -File `"$PSCommandPath`" -Port $Port" -Verb RunAs
        Exit
    }
}

Ensure-RunAsAdmin

if (-not (Test-Path $phpExe)) {
    Write-Error "php.exe not found in project root: $phpExe"
    exit 1
}

$phpArgs = "-S $bindHost`:$bindPort"
Write-Host "Starting PHP built-in server on http://$($bindHost):$bindPort ..."
$process = Start-Process -FilePath $phpExe -ArgumentList $phpArgs -WorkingDirectory $PSScriptRoot -PassThru
Start-Sleep -Seconds 2
if ($process.HasExited) {
    Write-Error "PHP server failed to start. Check that the port is free and try again."
    exit 1
}
Write-Host "PHP server started with PID $($process.Id). Opening browser..."
Start-Process "microsoft-edge:http://$($bindHost):$bindPort/index.html"
Write-Host "Admin page: http://$($bindHost):$bindPort/login.php"
Write-Host "If you need to stop the server, terminate PID $($process.Id) or close the PowerShell window."