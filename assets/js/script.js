// ملف: script.js — التفاعلات البسيطة في الموقع

// ===== 1) قائمة التنقل في الهاتف =====
const header = document.querySelector('header');          // شريط الرأس
const menuButton = document.getElementById('menuButton'); // زر القائمة

header.classList.add('has-js'); // علامة أن JavaScript يعمل، فيسمح CSS بإخفاء القائمة في الهاتف

// عند الضغط على الزر
menuButton.addEventListener('click', function () {
    header.classList.toggle('open'); // يضيف الصنف open إن لم يكن موجوداً، ويحذفه إن وُجد
});

// ===== 2) التحقق من نموذج التواصل =====
const contactForm = document.getElementById('contactForm'); // يكون null في غير صفحة التواصل

// ننفذ الكود فقط إذا كان النموذج موجوداً
if (contactForm) {
    // الحدث submit يقع عند الضغط على زر الإرسال
    contactForm.addEventListener('submit', function (event) {
        const name = document.getElementById('name').value.trim();       // trim تحذف الفراغات من الطرفين
        const email = document.getElementById('email').value.trim();
        const message = document.getElementById('message').value.trim();
        const error = document.getElementById('formError');              // مكان رسالة الخطأ

        // إذا كان أي حقل فارغاً (أو فراغات فقط)
        if (name === '' || email === '' || message === '') {
            event.preventDefault();                          // نمنع الإرسال
            error.textContent = 'الرجاء تعبئة جميع الحقول.'; // textContent تعرض نصاً فقط، فلا تسبب XSS
        } else {
            error.textContent = '';                          // لا يوجد خطأ
        }
    });
}

// ===== 3) تأكيد الحذف في لوحة التحكم =====
const deleteForms = document.querySelectorAll('.confirm-delete'); // كل نماذج الحذف

deleteForms.forEach(function (form) {
    form.addEventListener('submit', function (event) {
        // confirm تعرض نافذة «موافق / إلغاء» وتعيد true أو false
        if (!confirm('هل أنت متأكد من الحذف؟')) {
            event.preventDefault(); // إذا اختار «إلغاء» نمنع الإرسال
        }
    });
});

// ===== 4) الوضع الفاتح / الداكن (الافتراضي داكن) =====
const themeButton = document.getElementById('themeButton'); // الزر في الرأس

// نقرأ اختيار الزائر المحفوظ سابقاً. try/catch لأن التخزين قد يكون ممنوعاً في بعض المتصفحات
try {
    if (localStorage.getItem('theme') === 'light') {
        document.documentElement.classList.add('light'); // نفعّل الوضع الفاتح عند فتح الصفحة
    }
} catch (e) { /* نتجاهل الخطأ: يعمل الموقع بالوضع العادي */ }

themeButton.addEventListener('click', function () {
    // toggle تعيد true إذا أُضيف الصنف light، و false إذا حُذف
    const isLight = document.documentElement.classList.toggle('light');
    try {
        localStorage.setItem('theme', isLight ? 'light' : 'dark'); // نحفظ الاختيار للزيارة القادمة
    } catch (e) { /* لا مشكلة إن تعذر الحفظ */ }
});

// ===== 5) خطوات «كيف يعمل»: الضغط على خطوة يلوّنها =====
const steps = document.querySelectorAll('ol.card li'); // يكون فارغاً في الصفحات الأخرى

steps.forEach(function (step) {
    step.addEventListener('click', function () {
        step.classList.toggle('done'); // يضيف اللون أو يزيله
    });
});
