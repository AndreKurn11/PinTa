
param(
    [Parameter(Mandatory=$true)]
    [string]$Database,

    [string]$Bin = 'C:\xampp\mysql\bin',

    [string]$BackupDir = "$env:USERPROFILE\PinTa-Backups",

    [string]$Config = "$env:USERPROFILE\pinta-mysql.cnf"
)

$ErrorActionPreference = 'Stop'

if ($Database -notmatch '^[A-Za-z0-9_]+$') {
    throw 'Nama database tidak valid'
}

if (!(Test-Path -LiteralPath $Config)) {
    throw 'Buat file konfigurasi privat terlebih dahulu.'
}

New-Item -ItemType Directory -Force -Path $BackupDir | Out-Null

$stamp = Get-Date -Format 'yyyyMMdd_HHmmss_fff'

$file = Join-Path $BackupDir "${Database}_${stamp}.sql"

$partial = "$file.partial"

try {

    & "$Bin\mysqldump.exe" `
        "--defaults-extra-file=$Config" `
        --single-transaction `
        --quick `
        --routines `
        --triggers `
        --events `
        --hex-blob `
        --default-character-set=utf8mb4 `
        "--result-file=$partial" `
        $Database

    if ($LASTEXITCODE -ne 0 -or
        !(Test-Path $partial) -or
        (Get-Item $partial).Length -eq 0) {

        throw 'Dump gagal.'
    }

    Move-Item -LiteralPath $partial -Destination $file

    (Get-FileHash -LiteralPath $file -Algorithm SHA256).Hash |
        Set-Content -LiteralPath "$file.sha256" -Encoding ASCII

    Write-Host "Backup berhasil: $file"

} catch {

    if (Test-Path $partial) {
        Remove-Item -LiteralPath $partial
    }

    throw
}
