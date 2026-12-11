نظام نادي آفاق - PHP + MySQL

التثبيت على XAMPP:
1. انسخ مجلد afaq_php_system إلى C:\xampp\htdocs\
2. شغّل Apache و MySQL.
3. افتح http://localhost/phpmyadmin ثم استورد database.sql.
4. عدّل DB_USER و DB_PASS في config.php حسب إعداد MySQL.
5. افتح CMD:
   cd C:\xampp\htdocs\afaq_php_system
   C:\xampp\php\php.exe create_admin.php
   أنشئ اسم مستخدم وكلمة مرور قوية (12 حرفاً على الأقل).
6. الموقع: http://localhost/afaq_php_system/
7. لوحة الإدارة: http://localhost/afaq_php_system/admin.php

المزايا:
- تخزين طلبات التسجيل في MySQL ومنع تكرار البريد.
- رفع صورة اختيارية حتى 5MB بصيغ JPG/PNG/WEBP.
- عرض الطلبات والبحث والتصفية وقبول/رفض/حذف.
- تعديل مفاهيم آفاق التي تظهر حول الشعار وفي القسم المخصص.
- التحكم بتفعيل حركة الشعار وسرعتها وتأثير الفأرة.

الأمان:
- لا يوجد مدير افتراضي. أنشئ حساباً من سطر الأوامر.
- غيّر كلمة مرور MySQL قبل النشر.
- استخدم HTTPS على الاستضافة العامة وخذ نسخاً احتياطية من DB ومجلد uploads.
