@echo off
setlocal
where php >nul 2>nul
if errorlevel 1 (
  echo PHP was not found. Install PHP or start Apache with PHP support in XAMPP.
  echo Then run this script again from the project folder.
  pause
  exit /b 1
)
echo Starting the app at http://127.0.0.1:8000/bloodhome.html
echo Keep this window open. MySQL must be started separately.
php -S 127.0.0.1:8000 -t .
