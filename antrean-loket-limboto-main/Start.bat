@echo off
title Sistem Antrean KP2KP LIMBOTO
echo Selamat Datang di Sistem Antrean KP2KP LIMBOTO
echo Checking your system info, Please waiting...
systeminfo | findstr /c:"Host Name"
for /f "tokens=14" %%a in ('ipconfig ^| findstr IPv4') do set _IPaddr=%%a
echo.
echo Ip Addres :
ipconfig | findstr IPv4
echo.
echo Proses Menjalankan Aplikasi
echo.
echo Aplikasi Berada di direktori : %cd%
start php artisan clearLivewireTmp
echo.
cd %cd%
start php artisan serve --host=%_IPaddr% --port=8000
echo Aplikasi Berhasil Dijalankan
echo Aplikasi ini bisa di minimize, untuk menghentikan bisa di close
pause