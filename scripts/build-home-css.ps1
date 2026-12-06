# Generate the homepage stylesheet with the Tailwind CSS v3.4.17 CLI.
param([string] $TailwindCli = 'tailwindcss')

$ErrorActionPreference = 'Stop'
$compiler = (Get-Command $TailwindCli -CommandType Application).Source
$configPath = [IO.Path]::Combine([IO.Path]::GetTempPath(), "garuda-tailwind-$([guid]::NewGuid()).cjs")

Push-Location (Join-Path $PSScriptRoot '..')
try {
    # Use the same theme as pages that still load Tailwind in the browser.
    $head = Get-Content -LiteralPath 'partials/head.php' -Raw
    $config = [regex]::Match($head, '(?s)<script id="tailwind-config">tailwind\.config\s*=\s*(.+?)</script>')
    if (!$config.Success) {
        throw 'Could not find the shared Tailwind configuration.'
    }
    [IO.File]::WriteAllText($configPath, 'module.exports = ' + $config.Groups[1].Value)

    $sources = @(
        'home.php'
        'partials/customer_header.php'
        'partials/customer_footer.php'
        'partials/product_card.php'
        'assets/cart.js'
    )
    & $compiler --config $configPath --content ($sources -join ',') --output assets/home.css --minify
    if ($LASTEXITCODE -ne 0) {
        throw "Tailwind exited with code $LASTEXITCODE."
    }
} finally {
    if (Test-Path -LiteralPath $configPath) {
        Remove-Item -LiteralPath $configPath
    }
    Pop-Location
}
