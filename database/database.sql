-- ملف: database/database.sql — إنشاء قاعدة البيانات وجداولها
-- الاستيراد: phpMyAdmin ← تبويب Import ← اختر هذا الملف

-- إنشاء القاعدة بترميز utf8mb4 ليدعم العربية
CREATE DATABASE IF NOT EXISTS inference_db
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE inference_db; -- نعمل داخل هذه القاعدة
SET NAMES utf8mb4;  -- يضمن قراءة النص العربي في هذا الملف بشكل صحيح

-- جدول المدير: حساب واحد يكفي المشروع
CREATE TABLE IF NOT EXISTS admins (
    id              INT AUTO_INCREMENT PRIMARY KEY,   -- رقم يزيد تلقائياً
    username        VARCHAR(50)  NOT NULL UNIQUE,     -- UNIQUE: لا يتكرر الاسم
    password_hash   VARCHAR(255) NOT NULL,            -- كلمة المرور مشفّرة، وليست نصاً عادياً
    failed_attempts INT NOT NULL DEFAULT 0,           -- عدد محاولات الدخول الخاطئة المتتالية
    locked_until    DATETIME NULL                     -- وقت انتهاء القفل المؤقت (NULL = غير مقفل)
);

-- جدول المقالات التعليمية
CREATE TABLE IF NOT EXISTS articles (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    title      VARCHAR(200) NOT NULL,
    content    TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,                               -- وقت الإضافة
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP    -- يتحدث عند كل تعديل
);

-- جدول رسائل صفحة التواصل
CREATE TABLE IF NOT EXISTS messages (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)  NOT NULL,
    email      VARCHAR(150)  NOT NULL,
    message    VARCHAR(2000) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- مقالتان تجريبيتان حتى لا تظهر صفحة المقالات فارغة
INSERT INTO articles (title, content) VALUES
('لماذا يهم Inference؟',
 'النموذج بعد التدريب ملف أوزان لا يفيد وهو مخزّن. الاستدلال هو ما يحوّله إلى خدمة تجيب عن طلبات المستخدمين.'),
('الاستدلال على الجهاز', 'يمكن تشغيل بعض النماذج داخل الهاتف نفسه، فتبقى بيانات المستخدم عنده ولا يحتاج إلى إنترنت.');
