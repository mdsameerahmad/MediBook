$ErrorActionPreference='Stop'
Set-Location $PSScriptRoot
$base="$env:LOCALAPPDATA\SiteForge"
$php="$base\php84\php.exe"
$mysql="$base\local\mysql-8.4.13.1-winx64\bin\mysqld.exe"
New-Item -ItemType Directory -Force .local | Out-Null
function Expand-Dependency($url,$name,$dest) {
    curl.exe -fSL $url -o ".local/$name.zip"
    if ($LASTEXITCODE) {throw "Download failed"}
    tar -xf ".local/$name.zip" -C $dest
    if ($LASTEXITCODE) {throw "Extraction failed"}
}
if (!(Test-Path wordpress/wp-load.php)) {Expand-Dependency https://wordpress.org/wordpress-7.2.zip wp .}
if (!(Test-Path wordpress/wp-content/plugins/elementor/elementor.php)) {Expand-Dependency https://downloads.wordpress.org/plugin/elementor.4.4.3.zip el wordpress/wp-content/plugins}
if (!(Test-Path wordpress/wp-content/plugins/advanced-custom-fields/acf.php)) {Expand-Dependency https://downloads.wordpress.org/plugin/advanced-custom-fields.6.8.13.1.zip acf wordpress/wp-content/plugins}
if (!(Test-Path wordpress/wp-content/plugins/easy-appointments/main.php)) {Expand-Dependency https://downloads.wordpress.org/plugin/easy-appointments.4.0.7.zip ea wordpress/wp-content/plugins}
if (!(Test-Path wordpress/wp-content/plugins/wp-mail-smtp/wp_mail_smtp.php)) {Expand-Dependency https://downloads.wordpress.org/plugin/wp-mail-smtp.4.11.0.zip smtp wordpress/wp-content/plugins}
if (!(Get-NetTCPConnection -LocalPort 10258 -State Listen -ErrorAction SilentlyContinue)) {
    Start-Process $php -ArgumentList 'scripts/inbox.php' -WindowStyle Hidden -RedirectStandardError .local/inbox.log
}
$db="--datadir=""$PSScriptRoot\.local\db"""
if (!(Test-Path .local/db)) {
    Start-Process $mysql -ArgumentList "--no-defaults $db --initialize-insecure" -WindowStyle Hidden -Wait
    [guid]::NewGuid().ToString('N') | Set-Content .local/root.txt
}
if (!(Get-NetTCPConnection -LocalPort 3318 -State Listen -ErrorAction SilentlyContinue)) {
    Start-Process $mysql -ArgumentList "--no-defaults $db --mysqlx=OFF --bind-address=127.0.0.1 --port=3318" -WindowStyle Hidden
    Start-Sleep 4
}
& $php scripts/install.php
if ($LASTEXITCODE) {throw "Installation failed"}
& $php scripts/clinic.php
if ($LASTEXITCODE) {throw "Clinic setup failed"}
if (!(Get-NetTCPConnection -LocalPort 8088 -State Listen -ErrorAction SilentlyContinue)) {
    Start-Process $php -ArgumentList '-d zend_extension=opcache -d opcache.enable_cli=1 -d opcache.revalidate_freq=0 -S 127.0.0.1:8088 -t wordpress scripts/router.php' -WindowStyle Hidden -RedirectStandardError .local/server.log
}
Write-Host 'http://127.0.0.1:8088/'
