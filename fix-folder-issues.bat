@echo off
chcp 65001 >nul
echo ========================================
echo    إصلاح مشاكل المجلد
echo ========================================
echo.

echo التحقق من الملفات...
dir /b

echo.
echo التحقق من صلاحيات المجلد...
icacls . /grant %USERNAME%:F /T

echo.
echo إصلاح ترميز الملفات...
attrib -h -s -r *.* /s

echo.
echo التحقق من مساحة القرص...
dir | find "bytes free"

echo.
echo إنشاء مجلد جديد بدون أحرف عربية...
cd ..
if not exist "delivery-app" mkdir "delivery-app"
xcopy "مشروع توصيل نسخة معدلة\*" "delivery-app\" /E /I /Y /H

echo.
echo ========================================
echo تم الانتهاء من الإصلاح!
echo ========================================
echo.
echo المجلد الجديد: delivery-app
echo يمكنك الآن فتح المجلد الجديد بدون مشاكل
echo.
pause
