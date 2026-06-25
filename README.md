# نظام إدارة eventos و حجز تذاكر (فرق، فناني، عروض)
==============================================

## Overview & Project Purpose
نظام إدارة eventos و حجز تذاكر هو مشروع يهدف إلى توفير منصة إلكترونية لتدبير الأحداث والفعاليات، بما في ذلك الحفلات الموسيقية، العروض الفنية، والمهرجانات. يتيح النظام للمستخدمين حجز التذاكر بسهولة ويتابع أحدث الأحداث في منطقتهم.

## Project Structure Mapping
مخطط هيكل المشروع:

.
├── app
│   ├── models
│   ├── routes
│   ├── services
│   └── utils
├── config
├── database
├── docker
├── README.md
└── docker-compose.yml

## Running the Environment
لتشغيل البيئة باستخدام `docker-compose up`، اتبع الخطوات التالية:

1. تأكد من تثبيت `docker` و `docker-compose` على جهازك.
2. افتح Terminal وانتقل إلى دليل المشروع.
3. قم بتشغيل الأمر `docker-compose up -d` لتشغيل الحاويات في الخلفية.
4. انتظر حتى يتم تشغيل جميع الحاويات بنجاح.
5. افتح متصفحك وانتقل إلى `http://localhost:8080` لاستخدام النظام.

## Modules, Tables, and Roles
### Modules
* eventos: لإدارة الأحداث والفعاليات.
* tickets: لحجز التذاكر.
* artists: لإدارة الفنانين والموسيقيين.
* shows: لإدارة العروض الفنية.

### Tables
* eventos: جدول الأحداث.
* tickets: جدول التذاكر.
* artists: جدول الفنانين.
* shows: جدول العروض.

### Roles
* admin: للمسؤولين الذين يمكنهم إدارة النظام.
* user: للمستخدمين الذين يمكنهم حجز التذاكر ومتابعة الأحداث.

## Contact Developer
للمزيد من المعلومات أو للإبلاغ عن مشاكل، يرجى الاتصال بالمطور على:
* البريد الإلكتروني: [developer@example.com](mailto:developer@example.com)
* الهاتف: 0123456789
* موقع ويب: [www.example.com](http://www.example.com)

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com
