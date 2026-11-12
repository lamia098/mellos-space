<?php

/*
|--------------------------------------------------------------------------
| إعدادات بطاقة "انطلاقة" — Entelaqa ticket settings
|--------------------------------------------------------------------------
| عدّل النصوص هنا بدون ما تلمس القوالب.
*/

return [

    // بادئة رقم الرحلة على البطاقة (RAIC-0427 مثلاً)
    'flight_prefix' => 'RAIC',

    // أقصى عدد حروف للاسم
    'name_max' => 32,

    // اسم صاحب الموقع يظهر أسفل الصفحة — اتركه فاضي '' لإخفائه
    'credit' => 'LAMIA ALRASHEDI',



    // الشخصيات اللي تطلع في الـGIF (الوصف يروح للذكاء الاصطناعي)
    'characters' => [
        'MELLO' => 'MELLO: the pixel-art cat from the first reference image — a cream-white cat with orange/brown patches riding a purple flying saucer with a glass dome. Keep MELLO looking exactly like the reference.',
        'LELLO' => 'LELLO: the girl from the reference image — pixel-art anime girl with very long straight dark purple-black hair, violet eyes, silver headphones, black choker with a heart, off-shoulder loose top, calm slightly sleepy expression. Keep her look exactly like the reference image.',
    ],

    // قطة الرحلة (نفسها لكل البطاقات)
    'cat_name' => 'MELLO',
    'cat_skin' => 'gray',

    // توليد صورة البطاقة بالذكاء الاصطناعي (OpenAI)
    // حطي المفتاح في ملف .env:  OPENAI_API_KEY=sk-...
    'ai' => [
        'key'     => env('OPENAI_API_KEY'),
        'model'   => env('OPENAI_IMAGE_MODEL', 'gpt-image-2'),
        'quality' => env('OPENAI_IMAGE_QUALITY', 'low'),   // low أرخص وأسرع
        'size'    => '1024x1024',
        'timeout' => 120,
        // صورة LELLO المرجعية: تنرسل للذكاء الاصطناعي عشان يرسمها نفس الشكل
        'references' => ['images/mello-ref.png', 'images/lello-ref.png'],
    ],

    // وين تنحفظ الصور: 'public' محلياً، وعلى Laravel Cloud اسم الـ bucket disk
    'disk' => env('TICKET_DISK', 'public'),

    // أسئلة البرومبت — chips = اقتراحات سريعة
    'questions' => [
        'ar' => [
            'action' => ['q' => 'وش الفكرة؟ وش يصير بين MELLO و LELLO؟', 'ph' => 'مثال: MELLO يسرق شعر LELLO ويهرب',
                         'chips' => ['MELLO يزعج LELLO', 'LELLO تحضن MELLO', 'MELLO و LELLO يرقصون', 'LELLO تطعم MELLO سمكة']],
            'world'  => ['q' => 'وين يصير المشهد؟',            'ph' => 'مثال: غرفة ليلية فيها نافذة على المدينة',
                         'chips' => ['غرفة نوم مريحة', 'على سطح القمر', 'مقهى صغير', 'حديقة فيها ورد']],
            'colors' => ['q' => 'وش الألوان اللي تحبها؟',    'ph' => 'مثال: وردي فاتح وأزرق سماوي',
                         'chips' => ['وردي وبنفسجي', 'أزرق وفضي', 'ذهبي وكحلي', 'ألوان قوس قزح']],
            'style'  => ['q' => 'وش الستايل الفني؟',         'ph' => 'مثال: رسم كرتوني ناعم',
                         'chips' => ['بكسل آرت', 'رسم كرتوني', 'ألوان مائية', 'مجسّم ثلاثي الأبعاد']],
            'extra'  => ['q' => 'تفاصيل زيادة؟ (اختياري)',   'ph' => 'مثال: LELLO تضحك و MELLO ذيله يتحرك، والإضاءة دافية',
                         'chips' => []],
        ],
        'en' => [
            'action' => ['q' => 'What is the idea? What happens between MELLO and LELLO?', 'ph' => 'e.g. MELLO steals LELLO\'s hair tie and runs',
                         'chips' => ['MELLO annoys LELLO', 'LELLO hugs MELLO', 'MELLO and LELLO dance', 'LELLO feeds MELLO a fish']],
            'world'  => ['q' => 'Where does it happen?',      'ph' => 'e.g. a cozy room at night with a city window',
                         'chips' => ['A cozy bedroom', 'On the moon', 'A tiny café', 'A flower garden']],
            'colors' => ['q' => 'Which colors?',              'ph' => 'e.g. soft pink and sky blue',
                         'chips' => ['Pink and purple', 'Blue and silver', 'Gold and navy', 'Rainbow']],
            'style'  => ['q' => 'Which art style?',           'ph' => 'e.g. soft cartoon',
                         'chips' => ['Pixel art', 'Cartoon', 'Watercolor', '3D render']],
            'extra'  => ['q' => 'More details? (optional)',   'ph' => 'e.g. LELLO laughs while MELLO wags his tail, warm light',
                         'chips' => []],
        ],
    ],

    'text' => [
        'ar' => [
            'title'        => 'من خيال إلى فضاء ميلو',
            'kicker'       => "FROM IMAGINATION TO MELLO'S SPACE",
            'headline'     => 'من خيال إلى فضاء ميلو',
            'sub'          => 'اكتب اسمك، و MELLO بيطبع لك تذكرة السفر لفضائه 🛸',
            'placeholder'  => 'اكتب اسمك هنا',
            'cta'          => 'اطبع تذكرتي',
            'err_required' => 'اكتب اسمك أول 😺',
            'err_max'      => 'الاسم طويل شوي، اختصره',
            'role'         => 'رائد في المهمة',
            'boarding'     => 'بطاقة صعود',
            'mission'      => 'المهمة',
            'mission_val'  => 'استكشاف عالم الذكاء الاصطناعي',
            'flight'       => 'رقم الرحلة',
            'crew'         => 'مساعد الرحلة',
            'gate'         => 'البوابة',
            'gate_val'     => 'AI',
            'status'       => 'الحالة',
            'status_val'   => 'جاهز للإقلاع',
            'share_title'  => 'شارك تذكرتك',
            'share_x'      => 'X',
            'share_in'     => 'LinkedIn',
            'copy'         => 'نسخ الرابط',
            'copied'       => 'تم النسخ ✓',
            'again'        => 'بطاقة جديدة',
            'share_text'   => 'سافرت لفضاء ميلو 🛸 وسويت GIF لـ MELLO و LELLO بالذكاء الاصطناعي! هذي تذكرتي:',
            'made_by'      => 'صُمّم بواسطة',
            'lang_switch'  => 'EN',
            'step_name'    => 'اسمك',
            'step_prompt'  => 'اكتب فكرة الـGIF بالبرومبت',
            'prompt_hint'  => 'كل ما جاوبت أكثر وبتفاصيل أدق، طلعت الصورة أقرب لخيالك. هذا هو «هندسة الأوامر» ✨',
            'your_prompt'  => 'البرومبت حقك',
            'strength'     => ['ضعيف', 'متوسط', 'قوي', 'خرافي 🔥'],
            'strength_lbl' => 'قوة البرومبت',
            'generating'   => 'GENERATING',
            'gen_wait'     => 'الذكاء الاصطناعي يرسم لقطات الـGIF… ممكن ياخذ دقيقة',
            'gen_error'    => 'صار خطأ في توليد الصورة، جرّب مرة ثانية أو غيّر البرومبت شوي',
            'gen_off'      => 'التوليد مو مفعّل (ما فيه مفتاح API)، طلعت لك الصورة الافتراضية',
            'too_many'     => 'استنى شوي قبل ما تولّد بطاقة ثانية ⏳',
            'copy_prompt'  => 'نسخ البرومبت',
            'download_gif' => 'تحميل GIF',
            'lello_hi'     => 'أهلاً يا :name! 👋 أنا LELLO، صاحبة MELLO. وصلت فضاء ميلو! تبي نسوي GIF لي أنا و MELLO؟ اختر من القائمة..',
            'next'         => 'التالي ▶',
            'back'         => '◀ رجوع',
            'passenger'    => 'المسافر',
            'printing'     => 'MELLO يطبع تذكرتك…',
            'make_gif'     => 'سوّي الـGIF',
            'another_gif'  => 'سوّي GIF ثاني',
        ],
        'en' => [
            'title'        => "From Imagination to MELLO's Space",
            'kicker'       => "FROM IMAGINATION TO MELLO'S SPACE",
            'headline'     => "From Imagination to MELLO's Space",
            'sub'          => "Type your name and MELLO will print your ticket to his space 🛸",
            'placeholder'  => 'Your name',
            'cta'          => 'Print my ticket',
            'err_required' => 'Type your name first 😺',
            'err_max'      => 'That name is a bit long',
            'role'         => 'Mission Cadet',
            'boarding'     => 'Boarding Pass',
            'mission'      => 'Mission',
            'mission_val'  => 'Exploring the world of AI',
            'flight'       => 'Flight No.',
            'crew'         => 'Co-pilot',
            'gate'         => 'Gate',
            'gate_val'     => 'AI',
            'status'       => 'Status',
            'status_val'   => 'Ready for launch',
            'share_title'  => 'Share your pass',
            'share_x'      => 'X',
            'share_in'     => 'LinkedIn',
            'copy'         => 'Copy link',
            'copied'       => 'Copied ✓',
            'again'        => 'New pass',
            'share_text'   => "I flew to MELLO's space 🛸 and made an AI GIF of MELLO and LELLO! Here's my ticket:",
            'made_by'      => 'Made by',
            'lang_switch'  => 'ع',
            'step_name'    => 'Your name',
            'step_prompt'  => 'Write your GIF idea as a prompt',
            'prompt_hint'  => 'The more you answer and the more detail you give, the closer the image gets to your imagination. That is prompt engineering ✨',
            'your_prompt'  => 'Your prompt',
            'strength'     => ['Weak', 'Okay', 'Strong', 'Legendary 🔥'],
            'strength_lbl' => 'Prompt strength',
            'generating'   => 'GENERATING',
            'gen_wait'     => 'AI is drawing your GIF frames… this can take a minute',
            'gen_error'    => 'Image generation failed, try again or tweak your prompt',
            'gen_off'      => 'Generation is off (no API key), showing the default art',
            'too_many'     => 'Wait a moment before generating another pass ⏳',
            'copy_prompt'  => 'Copy prompt',
            'download_gif' => 'Download GIF',
            'lello_hi'     => "Hi :name! 👋 I'm LELLO, MELLO's friend. Welcome to MELLO's space! Want to make a GIF of me and MELLO? Pick from the menu…",
            'next'         => 'Next ▶',
            'back'         => '◀ Back',
            'passenger'    => 'PASSENGER',
            'printing'     => 'MELLO is printing your ticket…',
            'make_gif'     => 'Make the GIF',
            'another_gif'  => 'Make another GIF',
        ],
    ],
];
