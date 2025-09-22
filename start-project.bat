@echo off
echo ========================================
echo    مشروع منصة التوصيل
echo ========================================
echo.

REM التحقق من وجود XAMPP
if exist "C:\xampp\xampp-control.exe" (
    echo تم العثور على XAMPP...
    echo تشغيل XAMPP...
    start "" "C:\xampp\xampp-control.exe"
    timeout /t 3 /nobreak >nul
) else (
    echo تحذير: لم يتم العثور على XAMPP في المسار الافتراضي
    echo يرجى تشغيل خادم الويب يدوياً
    echo.
)

REM انتظار قليل لتشغيل الخادم
echo انتظار تشغيل الخادم...
timeout /t 5 /nobreak >nul

REM فتح المشروع في المتصفح
echo فتح المشروع في المتصفح...
start "" "http://localhost/delivery-project/"

echo.
echo ========================================
echo تم تشغيل المشروع بنجاح!
echo ========================================
echo.
echo إذا لم يفتح المشروع تلقائياً، اذهب إلى:
echo http://localhost/delivery-project/
echo.
echo اضغط أي مفتاح للخروج...
pause >nul
