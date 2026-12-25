@echo off
cd /d "%~dp0"
title Installation GestConges
echo.
echo  INSTALLATION DU PROJET
echo.
echo  1. Demarrez Wampserver et attendez que son icone soit verte.
echo  2. La base "gestion_conges" sera effacee puis recreee.
echo.
choice /c ON /m "Continuer ? O = oui, N = non"
if errorlevel 2 exit /b

if exist "C:\wamp64\bin\php\php8.3.28\php.exe" set "PATH=C:\wamp64\bin\php\php8.3.28;%PATH%"

where php >nul 2>nul
if errorlevel 1 echo PHP est introuvable. & goto erreur
where composer >nul 2>nul
if errorlevel 1 echo Composer est introuvable. Installez-le depuis https://getcomposer.org/download & goto erreur
where npm >nul 2>nul
if errorlevel 1 echo Node.js est introuvable. Installez-le depuis https://nodejs.org & goto erreur

echo.
echo  [1/3] Laravel
cd backend
call composer install
if errorlevel 1 goto erreur
if not exist .env (
  copy .env.example .env >nul
  php artisan key:generate
)

echo.
echo  [2/3] Base de donnees
php artisan db:wipe --force >nul 2>nul
php artisan migrate --seed --force
if errorlevel 1 goto base

echo.
echo  [3/3] React
cd ..\frontend
call npm install
if errorlevel 1 goto erreur
if not exist .env copy .env.example .env >nul

echo.
echo  Installation terminee. Double-cliquez maintenant sur 2_lancer.bat
echo.
pause
exit /b

:base
echo.
echo  Erreur pendant la creation de la base. Lisez le message en rouge plus haut.
echo  Si la connexion est refusee, verifiez que Wampserver est vert.
echo  Si MySQL a un mot de passe ou un autre port, changez DB_PASSWORD ou DB_PORT dans backend\.env
:erreur
echo.
echo  Installation arretee. Faites une capture de cette fenetre.
echo.
pause
