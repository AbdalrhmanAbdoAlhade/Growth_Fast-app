# 🖥️ مشروع إدارة الموقع (Website Management API)

نظام ويب احترافي لإدارة محتوى الموقع والتواصل مع العملاء، مع دعم كامل للوحة تحكم Backend وواجهات API جاهزة للتكامل مع أي Frontend.

---

## 🌟 المميزات الرئيسية

* إدارة **إعدادات التطبيق** (App Settings) مع شعار، وصف، بيانات التواصل، الموقع الجغرافي (Latitude & Longitude).
* إدارة **من نحن** (About Us) مع محتوى وصور.
* إدارة **المنشورات/المقالات** (Posts) مع نشر، تعديل، حذف، وتحكم في حالة النشر.
* إدارة **روابط وسائل التواصل الاجتماعي** مع أيقونات وروابط جاهزة.
* إدارة **رسائل التواصل** (Contact Messages) مع إشعارات بريدية تلقائية.
* نظام **المستخدمين** مع تسجيل، تسجيل دخول، عرض البروفايل، وخروج.
* **حماية API** باستخدام **Laravel Sanctum**.
* دعم **إرسال الإيميلات في الخلفية (Queue)** مع إشعارات تلقائية للمدير والمستخدم.

---

## 🛠️ التقنيات المستخدمة

* **Backend:** Laravel 10
* **Authentication:** Laravel Sanctum
* **Database:** MySQL / MariaDB
* **Mailing:** SMTP (يمكن استخدام Gmail أو أي SMTP آخر)
* **Queue:** Database Driver (Laravel Queue)

---

## 📦 تثبيت المشروع

1. استنساخ المشروع:

```bash
git clone <your-repo-url>
cd <project-folder>
```

2. تثبيت الاعتماديات:

```bash
composer install
```

3. إعداد البيئة:

```bash
cp .env.example .env
php artisan key:generate
```

4. إعداد البريد:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_email_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your_email@gmail.com
MAIL_FROM_NAME="اسم الموقع"
QUEUE_CONNECTION=database
```

5. إنشاء الجداول:

```bash
php artisan migrate
```

6. إنشاء جدول الـ Queue:

```bash
php artisan queue:table
php artisan migrate
```

7. تشغيل الـ Queue Worker:

```bash
php artisan queue:work
```

---

## 🚀 استخدام الـ API

### Auth

| Method | Endpoint  | Description            |
| ------ | --------- | ---------------------- |
| POST   | /register | تسجيل مستخدم جديد      |
| POST   | /login    | تسجيل دخول             |
| GET    | /profile  | بيانات المستخدم (محمي) |
| POST   | /logout   | تسجيل الخروج (محمي)    |

---

### App Settings

| Method | Endpoint  | Description                  |
| ------ | --------- | ---------------------------- |
| GET    | /settings | عرض الإعدادات العامة         |
| POST   | /settings | إضافة/تحديث الإعدادات (محمي) |
| DELETE | /settings | حذف الإعدادات (محمي)         |

---

### About Us

| Method | Endpoint  | Description                 |
| ------ | --------- | --------------------------- |
| GET    | /about-us | عرض بيانات من نحن           |
| POST   | /about-us | إنشاء/تحديث البيانات (محمي) |
| DELETE | /about-us | حذف البيانات (محمي)         |

---

### Posts

| Method | Endpoint                   | Description             |
| ------ | -------------------------- | ----------------------- |
| GET    | /posts                     | عرض جميع المنشورات      |
| POST   | /posts                     | إنشاء منشور جديد (محمي) |
| GET    | /posts/{id}                | عرض منشور واحد          |
| POST   | /posts/{id}                | تعديل المنشور (محمي)    |
| DELETE | /posts/{id}                | حذف المنشور (محمي)      |
| POST   | /posts/{id}/toggle-publish | تغيير حالة النشر (محمي) |

---

### Social Media Links

| Method | Endpoint                 | Description         |
| ------ | ------------------------ | ------------------- |
| GET    | /social-media-links      | عرض جميع الروابط    |
| GET    | /social-media-links/{id} | عرض رابط واحد       |
| POST   | /social-media-links      | إنشاء رابط (محمي)   |
| PUT    | /social-media-links/{id} | تعديل الرابط (محمي) |
| DELETE | /social-media-links/{id} | حذف الرابط (محمي)   |

---

### Contact Messages

| Method | Endpoint               | Description             |
| ------ | ---------------------- | ----------------------- |
| POST   | /contact-messages      | إرسال رسالة من العميل   |
| GET    | /contact-messages      | عرض جميع الرسائل (محمي) |
| GET    | /contact-messages/{id} | عرض رسالة واحدة (محمي)  |
| DELETE | /contact-messages/{id} | حذف رسالة (محمي)        |

> 💌 عند إرسال رسالة من العميل:
>
> * تصل رسالة تلقائيًا للإيميل الثابت: `abdo.king22227@gmail.com`
> * تصل رسالة تأكيد للعميل بأنه تم استلام الرسالة وسيتم التواصل معه في أقرب وقت.
> * الإيميلات تعمل في الخلفية باستخدام Queue.

---

## 🔒 حماية الـ API

* جميع المسارات التي تتعلق بإنشاء، تعديل، حذف محمية بميدل وير **auth:sanctum**
* المسارات العامة: عرض البيانات وارسال رسائل التواصل

---

## 💡 ملاحظات

* جميع الصور المرفوعة يتم حفظها في `storage/app/public` ويمكن الوصول لها عن طريق `url('public/storage/...')`
* يمكن توسيع المشروع لإضافة ميزات مثل:

  * SEO settings
  * إعدادات متعددة اللغات
  * Dashboard لإحصائيات الزوار

---

## 📬 البريد الإلكتروني

* البريد للإشعارات: `abdo.king22227@gmail.com`
* يمكن تعديل البريد بسهولة من خلال `.env`

---

## ⚡ تشغيل المشروع محليًا

```bash
php artisan serve
```

> يمكن الوصول للـ API عبر: `http://localhost:8000/api/...`

---

## 👨‍💻 المؤلف

* اسم المطور: عبد الرحمن عبد النبي
* البريد الإلكتروني: [abdo.king22227@gmail.com](mailto:abdo.king22227@gmail.com)


---
