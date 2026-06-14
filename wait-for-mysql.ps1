<#
wait-for-mysql.ps1
Waits for a MySQL TCP port to become available on the host.
Usage: .\wait-for-mysql.ps1 -Host localhost -Port 3306 -TimeoutSec 120
#>
param(
    [string]$Host = '127.0.0.1',
    [int]$Port = 3306,
    [int]$TimeoutSec = 120
)

$start = Get-Date
Write-Host "Waiting for MySQL at $Host:$Port (timeout ${TimeoutSec}s)..."
while ((Get-Date) -lt $start.AddSeconds($TimeoutSec)) {
    $res = Test-NetConnection -ComputerName $Host -Port $Port -WarningAction SilentlyContinue
    if ($res -and $res.TcpTestSucceeded) {
        Write-Host "MySQL is reachable at $Host:$Port" -ForegroundColor Green
        exit 0
    }
    Start-Sleep -Seconds 2
}

Write-Error "Timed out waiting for MySQL at $Host:$Port after ${TimeoutSec}s"
exit 1
