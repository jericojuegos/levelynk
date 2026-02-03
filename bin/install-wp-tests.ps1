<#
.SYNOPSIS
    Installs WordPress Test Library for PHPUnit on Windows.
.DESCRIPTION
    Downloads the WordPress Unit Test scaffolding (svn export) to a temporary directory
    and configures the database connection.
.PARAMETER DbName
    The database name. Default: levelynk_tests
.PARAMETER DbUser
    The database user. Default: root
.PARAMETER DbPass
    The database password. Default: (empty)
.PARAMETER DbHost
    The database host. Default: localhost
#>
param(
    [string]$DbName = 'levelynk_tests',
    [string]$DbUser = 'root',
    [string]$DbPass = '',
    [string]$DbHost = 'localhost'
)

$TmpDir = [System.IO.Path]::GetTempPath()
$WpTestsDir = Join-Path $TmpDir 'wordpress-tests-lib'

Write-Host "Setting up WordPress Tests in: $WpTestsDir" -ForegroundColor Cyan

# 1. Create Directory
if (-not (Test-Path $WpTestsDir)) {
    New-Item -ItemType Directory -Force -Path $WpTestsDir | Out-Null
}

# 2. Download Files (SVN Export equivalent via Zip)
$ZipUrl = "https://github.com/WordPress/wordpress-develop/archive/refs/heads/trunk.zip"
$ZipFile = Join-Path $TmpDir "wordpress-develop.zip"

if (-not (Test-Path "$WpTestsDir/includes/functions.php") -or -not (Test-Path "$WpTestsDir/wordpress/wp-settings.php")) {
    Write-Host "Downloading WordPress Test Suite..."
    Invoke-WebRequest -Uri $ZipUrl -OutFile $ZipFile
    
    Write-Host "Extracting..."
    Expand-Archive -Path $ZipFile -DestinationPath "$TmpDir/wp-develop-extract" -Force
    
    # Move required files
    # 1. Test Includes
    $SourceIncludes = "$TmpDir/wp-develop-extract/wordpress-develop-trunk/tests/phpunit/includes"
    Copy-Item -Path $SourceIncludes -Destination $WpTestsDir -Recurse -Force
    
    # 2. Test Data
    $SourceData = "$TmpDir/wp-develop-extract/wordpress-develop-trunk/tests/phpunit/data"
    Copy-Item -Path $SourceData -Destination $WpTestsDir -Recurse -Force

    # 3. WordPress Core (src)
    $SourceCore = "$TmpDir/wp-develop-extract/wordpress-develop-trunk/src"
    $DestCore = Join-Path $WpTestsDir "wordpress"
    if (-not (Test-Path $DestCore)) {
        New-Item -ItemType Directory -Force -Path $DestCore | Out-Null
    }
    Copy-Item -Path "$SourceCore/*" -Destination $DestCore -Recurse -Force

    # Clean up
    Remove-Item $ZipFile
    Remove-Item "$TmpDir/wp-develop-extract" -Recurse -Force
}

# 3. Create Config
$ConfigFile = Join-Path $WpTestsDir "wp-tests-config.php"
$CoreDir = (Join-Path $WpTestsDir 'wordpress').Replace('\', '/') + '/' 

$ConfigContent = @"
<?php
define( 'ABSPATH', '$CoreDir' );
define( 'DB_NAME', '$DbName' );
define( 'DB_USER', '$DbUser' );
define( 'DB_PASSWORD', '$DbPass' );
define( 'DB_HOST', '$DbHost' );
define( 'DB_CHARSET', 'utf8' );
define( 'DB_COLLATE', '' );

define( 'WP_TESTS_DOMAIN', 'example.org' );
define( 'WP_TESTS_EMAIL', 'admin@example.org' );
define( 'WP_TESTS_TITLE', 'Test Blog' );

define( 'WP_PHP_BINARY', 'php' );

define( 'WPLANG', '' );
"@

Set-Content -Path $ConfigFile -Value $ConfigContent
Write-Host "Config created at: $ConfigFile" -ForegroundColor Green

Write-Host "Done! Set this env var to run tests:" -ForegroundColor Yellow
Write-Host "  `$env:WP_TESTS_DIR='$WpTestsDir'"
