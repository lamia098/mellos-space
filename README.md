# من خيال إلى فضاء ميلو — From Imagination to MELLO's Space (Laravel + Blade)

1. **واجهة محل بكسل "MELLO'S SPACE"** (لافتة نيون OPEN، قطط فضاء صغيرة) — الطالب يكتب اسمه.
2. **MELLO بصحنه الطائر يطبع التذكرة** (تذكرة كلاسيكية بستايل بكسل: ADMIT ONE، أشعة، FLY TO SPACE MELLO، رقم، باركود).
3. بعد الطباعة **العالم يتغير**: سما بنفسجية متحركة وقطط فضاء تطير.
4. تطلع **LELLO** بقائمة بستايل ألعاب البكسل: خيارات خطوة بخطوة (الفكرة، المكان، الألوان، الستايل، تفاصيل)
   مع البرومبت المباشر ومقياس قوته.
5. الذكاء الاصطناعي (OpenAI) يرسم 4 لقطات بمرجع صور MELLO و LELLO، والسيرفر يصنع منها **GIF متحرك حقيقي**
   ينحط في وسط التذكرة + زر تحميل + مشاركة X و LinkedIn.

## التشغيل محلياً

```bash
composer create-project laravel/laravel mellos-space
cd mellos-space
# انسخي محتوى هذا المجلد فوق المشروع (يستبدل routes/web.php)
php artisan storage:link
php artisan serve
```

## مفتاح OpenAI

في `.env` محلياً، أو في **Environment variables** على Laravel Cloud:

```
OPENAI_API_KEY=sk-...
OPENAI_IMAGE_MODEL=gpt-image-2
OPENAI_IMAGE_QUALITY=low
```

- بدون مفتاح: كل شي يشتغل، والتذكرة تطلع بـ MELLO الافتراضي.
- حد: 5 توليدات بالدقيقة لكل جهاز (`routes/web.php`).
- لا ترفعين `.env` على GitHub.
- على Laravel Cloud أضيفي **Object Storage (Bucket)** وحطي `TICKET_DISK` = اسم الـ disk.

## الملفات

| الملف | وش فيه |
|---|---|
| `routes/web.php` | `/` ، `/ticket?name=` ، `POST /ticket` (توليد) ، `/t/{id}` (تذكرة محفوظة) |
| `app/Http/Controllers/TicketController.php` | البرومبت، OpenAI (مع صور المرجع)، حفظ الـGIF |
| `app/Support/GifMaker.php` | يحوّل اللقطات الأربع لـ GIF متحرك (GD) |
| `config/ticket.php` | النصوص، الأسئلة والخيارات، وصف الشخصيات، إعدادات الذكاء الاصطناعي، اسمك |
| `resources/views/ticket/index.blade.php` | واجهة المحل + الاسم |
| `resources/views/ticket/show.blade.php` | الطباعة + التذكرة + قائمة LELLO + المشاركة |
| `resources/views/ticket/_store.blade.php` / `_tree.blade.php` | رسومات البكسل |
| `public/images` | MELLO (صحن طائر)، LELLO، القطط الطايرة، أشعة التذكرة، صور المرجع |
| `public/media/world.mp4` | خلفية العالم بعد الطباعة |
| `public/css/mello.css` · `public/js/ticket.js` | التصميم والحركات |
