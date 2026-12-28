# Local WordPress setup: powershell -ExecutionPolicy Bypass -File local\setup.ps1
Set-Location (Split-Path $PSScriptRoot)

function Invoke-Wp {
  docker compose run --rm cli wp @args
  if ($LASTEXITCODE -ne 0) { throw "wp $args failed" }
}

docker compose up -d
if ($LASTEXITCODE -ne 0) { throw "docker compose up failed" }

# Wait for the WordPress container to finish copying core files
for ($i = 0; $i -lt 60; $i++) {
  try { Invoke-WebRequest "http://localhost:8088/wp-login.php" -UseBasicParsing -TimeoutSec 5 | Out-Null; break } catch { Start-Sleep 2 }
}

Invoke-Wp core install --url=http://localhost:8088 "--title=Veritas Legal" --admin_user=admin --admin_password=admin --admin_email=admin@example.test --skip-email
Invoke-Wp language core install vi --activate
Invoke-Wp option update blogdescription "Precision. Power. Justice."
Invoke-Wp option update timezone_string Asia/Ho_Chi_Minh
Invoke-Wp option update posts_per_page 10
Invoke-Wp option update default_comment_status closed
Invoke-Wp rewrite structure "/%postname%/" --hard
Invoke-Wp theme activate veritas-legal
Invoke-Wp eval-file /local/seed.php --user=admin
Write-Output "Ready: http://localhost:8088  |  admin: http://localhost:8088/wp-admin (admin / admin, local only)"
