# 📚 DemoBook - سیستم مدیریت کتابخانه شخصی

![Laravel](https://img.shields.io/badge/Laravel-10-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.2-blue.svg)
![License](https://img.shields.io/badge/License-MIT-green.svg)
![Demo](https://img.shields.io/badge/Demo-Online-brightgreen.svg)

---

### 🎉 **دموی زنده پروژه**
👉 **https://demobook.cloudecode.ir**  

---

## 🚀 ویژگی‌های کلیدی
| ویژگی | توضیح |
|-------|-------|
| 👤 **حساب کاربری شخصی** | هر کاربر فقط کتاب‌ها و دسته‌بندی‌های خودش رو می‌بینه |
| 📖 **مدیریت کتاب** | افزودن، ویرایش، حذف + آپلود کاور |
| 🗂️ **دسته‌بندی اختصاصی** | هر کاربر دسته‌بندی‌های خودش رو داره |
| 🔐 **تغییر رمز عبور** | از پروفایل با امنیت بالا |
| 🎨 **طراحی ریسپانسیو** | با Bootstrap 5 + DataTables |
| ⚡ **جستجوی هوشمند** | در عنوان، نویسنده، ناشر و دسته‌بندی |
| 🔔 **پیام‌های زیبا** | با SweetAlert2 |
| 🌐 **کاملاً فارسی** | فونت وزیر + تقویم شمسی |

---

## 🛠️ تکنولوژی‌ها
- **Laravel 10**
- **Blade Templates**
- **MySQL**
- **Bootstrap 5**
- **DataTables**
- **SweetAlert2**
- **Font Awesome 6**

---

## 📸 اسکرین‌شات‌ها
```
داشبورد      ← کتاب‌های من: ۱۲ | دسته‌بندی: ۵
لیست کتاب‌ها  ← جستجو + صفحه‌بندی + کاور
فرم افزودن    ← آپلود تصویر + انتخاب دسته
پروفایل      ← تغییر نام، ایمیل و رمز
```

---

## ⚙️ نصب محلی (برای توسعه)

```bash
git clone https://github.com/vahidzahani/demobook.git
cd demobook
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

> سپس به `http://localhost:8000` برو و ثبت‌نام کن!

---

## 🌍 دپلوی روی cPanel (بدون SSH)
1. پروژه رو ZIP کن  
2. در File Manager → `public_html` آپلود و Extract کن  
3. محتوای `public/` رو به root منتقل کن  
4. `.env` رو ویرایش کن (دیتابیس + `APP_URL`)  
5. migrate رو با فایل موقت اجرا کن  
6. تمام! 🚀


## 🤝 مشارکت
- ⭐ استار بده!
- فورک کن و PR بزن
- باگ دیدی؟ Issue باز کن

---

## 📄 لایسنس
MIT © 2025 - DemoBook

---
**ساخته شده با ❤️ و Laravel**  
هر سوالی داشتی در دمو پیام بده یا Issue باز کن! 😊