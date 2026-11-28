$ErrorActionPreference = 'Stop'

$composeFiles = @('-f', 'compose.yaml')
if (Test-Path -LiteralPath 'compose.override.yaml') {
    $composeFiles += @('-f', 'compose.override.yaml')
}
$composeFiles += @('-f', 'compose.dev.yaml')

docker compose @composeFiles up -d --build
if ($LASTEXITCODE -ne 0) {
    exit $LASTEXITCODE
}

docker compose @composeFiles exec -T app php artisan view:clear
if ($LASTEXITCODE -ne 0) {
    exit $LASTEXITCODE
}

docker compose @composeFiles ps
if ($LASTEXITCODE -ne 0) {
    exit $LASTEXITCODE
}
