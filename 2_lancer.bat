@echo off
cd /d "%~dp0"
if exist "C:\wamp64\bin\php\php8.3.28\php.exe" set "PATH=C:\wamp64\bin\php\php8.3.28;%PATH%"

if not exist backend\vendor goto manque
if not exist frontend\node_modules goto manque

rem Applique les changements de la base recus avec git pull, sans effacer les donnees
cd backend
php artisan migrate --force
if errorlevel 1 call :base
cd ..

start "Laravel" cmd /k "cd backend && php artisan serve"
start "React" cmd /k "cd frontend && npm run dev"
timeout /t 6 >nul
start http://localhost:5173
exit /b

:manque
echo Lancez d'abord 1_installer.bat
pause
exit /b

:base
echo.
echo La base de donnees n'a pas ete mise a jour. Verifiez que MySQL est demarre (Wamp ou XAMPP).
echo Si le message continue, faites une capture de cette fenetre.
pause
exit /b
