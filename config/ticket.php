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
        'Mello' => 'Mello: the pixel-art cat from the first reference image — a cream-white cat with orange/brown patches riding a purple flying saucer with a glass dome. Keep Mello looking exactly like the reference.',
        'Lelo' => 'Lelo: the girl from the 2nd reference image — pixel-art anime girl with purple hair, big sparkly purple eyes with star highlights, pink blushing cheeks, a black choker, cute and cheerful. Keep her look exactly like the reference.',
    ],

    // قطة الرحلة (نفسها لكل البطاقات)
    'cat_name' => 'Mello',
    'cat_skin' => 'gray',

    // توليد صورة البطاقة بالذكاء الاصطناعي (OpenAI)
    // حطي المفتاح في ملف .env:  OPENAI_API_KEY=sk-...
    'ai' => [
        'key'     => env('OPENAI_API_KEY'),
        'model'   => env('OPENAI_IMAGE_MODEL', 'gpt-image-2'),
        'quality' => env('OPENAI_IMAGE_QUALITY', 'low'),   // low أرخص وأسرع
        'size'    => '1024x1024',
        'timeout' => 120,
        // صورة Lelo المرجعية: تنرسل للذكاء الاصطناعي عشان يرسمها نفس الشكل
        'references' => ['images/mello-ref.png', 'images/lello.jpg'],
    ],

    // وين تنحفظ الصور: 'public' محلياً، وعلى Laravel Cloud اسم الـ bucket disk
    'disk' => env('TICKET_DISK', 'public'),

    // أسئلة البرومبت — chips = اقتراحات سريعة
    'questions' => [
        'ar' => [
            'action' => ['q' => 'وش الفكرة؟ وش يصير بين Mello و Lelo؟', 'ph' => 'مثال: Mello يسرق شعر Lelo ويهرب',
                         'chips' => ['Mello و Lelo يرقصون', 'Mello ينط فوق كرة ديسكو']],
            'world'  => ['q' => 'وين يصير المشهد؟',            'ph' => 'مثال: غرفة ليلية فيها نافذة على المدينة',
                         'chips' => ['غرفة نوم مريحة', 'على سطح القمر']],
            'colors' => ['q' => 'وش الألوان اللي تحبها؟',    'ph' => 'مثال: وردي فاتح وأزرق سماوي',
                         'chips' => ['وردي وبنفسجي', 'أزرق وفضي']],
            'style'  => ['q' => 'وش الستايل الفني؟',         'ph' => 'مثال: رسم كرتوني ناعم',
                         'chips' => ['بكسل آرت', 'رسم كرتوني']],
            'extra'  => ['q' => 'تفاصيل زيادة؟ (اختياري)',   'ph' => 'مثال: Lelo تضحك و Mello ذيله يتحرك، والإضاءة دافية',
                         'chips' => []],
        ],
        'en' => [
            'action' => ['q' => 'What is the idea? What happens between Mello and Lelo?', 'ph' => 'e.g. Mello steals Lelo\'s hair tie and runs',
                         'chips' => ['Mello and Lelo dancing', 'Mello jumps on a disco ball']],
            'world'  => ['q' => 'Where does it happen?',      'ph' => 'e.g. a cozy room at night with a city window',
                         'chips' => ['A cozy bedroom', 'On the moon']],
            'colors' => ['q' => 'Which colors?',              'ph' => 'e.g. soft pink and sky blue',
                         'chips' => ['Pink and purple', 'Blue and silver']],
            'style'  => ['q' => 'Which art style?',           'ph' => 'e.g. soft cartoon',
                         'chips' => ['Pixel art', 'Cartoon']],
            'extra'  => ['q' => 'More details? (optional)',   'ph' => 'e.g. Lelo laughs while Mello wags his tail, warm light',
                         'chips' => []],
        ],
    ],

    'text' => [
        'ar' => [
            'title'        => 'من خيال إلى فضاء ميلو',
            'kicker'       => "FROM IMAGINATION TO Mello's Space",
            'headline'     => 'من خيال إلى فضاء ميلو',
            'sub'          => 'اكتب اسمك، و Mello بيطبع لك تذكرة السفر لفضائه 🛸',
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
            'share_text'   => 'سافرت لفضاء ميلو 🛸 وسويت GIF لـ Mello و Lelo بالذكاء الاصطناعي! هذي تذكرتي:',
            'made_by'      => 'صُمّم بواسطة',
            'lang_switch'  => 'EN',
            'step_name'    => 'اسمك',
            'step_prompt'  => 'اكتب فكرة الـGIF بالبرومبت',
            'prompt_hint'  => 'كل ما جاوبت أكثر وبتفاصيل أدق، طلعت الصورة أقرب لخيالك. هذا هو «هندسة الأوامر» ✨',
            'your_prompt'  => 'البرومبت حقك',
            'strength'     => ['ضعيف', 'متوسط', 'قوي', 'خرافي 🔥'],
            'strength_lbl' => 'قوة البرومبت',
            'generating'   => 'GENERATING',
            'gen_wait'     => 'Mello يجهّز الـGIF حقك…',
            'gen_error'    => 'صار خطأ في توليد الصورة، جرّب مرة ثانية أو غيّر البرومبت شوي',
            'gen_off'      => 'التوليد مو مفعّل (ما فيه مفتاح API)، طلعت لك الصورة الافتراضية',
            'too_many'     => 'استنى شوي قبل ما تولّد بطاقة ثانية ⏳',
            'copy_prompt'  => 'نسخ البرومبت',
            'download_gif' => 'تحميل GIF',
            'lello_hi'     => 'أهلاً يا :name! 👋 أنا Lelo، صاحبة Mello. وصلت فضاء ميلو! وش تبي نسوي؟ ترفع مقطع من الاستديو، أو نسوي GIF لي أنا و Mello؟',
            'clip_title'   => 'حوّل مقطعك لـ GIF',
            'mode_clip'    => 'ارفع مقطع من الاستديو',
            'mode_clip_sub'=> 'اختار جزء من فيديو ويصير GIF',
            'mode_ai'      => 'سوّي GIF لـ Lelo و Mello',
            'mode_ai_sub'  => 'جاوب على أسئلتي سؤال سؤال والذكاء الاصطناعي يرسمه',
            'mode_back'    => '◀ رجوع للخيارات',
            'make_ai'      => 'ارسم الـGIF',
            'clip_pick'    => '🎬 اختر مقطع من الاستديو',
            'clip_start'   => 'من وين يبدأ؟',
            'clip_len'     => 'كم ثانية؟',
            'clip_err_type'=> 'هذا مو مقطع فيديو، اختر فيديو من الاستديو',
            'clip_err_read'=> 'ما قدرت أقرأ المقطع، جرّب مقطع ثاني',
            'next'         => 'التالي ▶',
            'back'         => '◀ رجوع',
            'passenger'    => 'المسافر',
            'printing'     => 'Mello يطبع تذكرتك…',
            'make_gif'     => 'حوّل لـ GIF',
            'another_gif'  => 'سوّي GIF ثاني',
        ],
        'en' => [
            'title'        => "From Imagination to Mello's Space",
            'kicker'       => "FROM IMAGINATION TO Mello's Space",
            'headline'     => "From Imagination to Mello's Space",
            'sub'          => "Type your name and Mello will print your ticket to his space 🛸",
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
            'share_text'   => "I flew to Mello's space 🛸 and made an AI GIF of Mello and Lelo! Here's my ticket:",
            'made_by'      => 'Made by',
            'lang_switch'  => 'ع',
            'step_name'    => 'Your name',
            'step_prompt'  => 'Write your GIF idea as a prompt',
            'prompt_hint'  => 'The more you answer and the more detail you give, the closer the image gets to your imagination. That is prompt engineering ✨',
            'your_prompt'  => 'Your prompt',
            'strength'     => ['Weak', 'Okay', 'Strong', 'Legendary 🔥'],
            'strength_lbl' => 'Prompt strength',
            'generating'   => 'GENERATING',
            'gen_wait'     => 'Mello is preparing your GIF…',
            'gen_error'    => 'Image generation failed, try again or tweak your prompt',
            'gen_off'      => 'Generation is off (no API key), showing the default art',
            'too_many'     => 'Wait a moment before generating another pass ⏳',
            'copy_prompt'  => 'Copy prompt',
            'download_gif' => 'Download GIF',
            'lello_hi'     => "Hi :name! 👋 I'm Lelo, Mello's friend. Welcome to Mello's space! What shall we do? Upload a clip from your gallery, or make a GIF of me and Mello?",
            'clip_title'   => 'Turn your clip into a GIF',
            'mode_clip'    => 'Upload a clip from your gallery',
            'mode_clip_sub'=> 'Pick part of a video and turn it into a GIF',
            'mode_ai'      => 'Make a Lelo & Mello GIF',
            'mode_ai_sub'  => 'Answer my questions one by one and AI draws it',
            'mode_back'    => '◀ Back to choices',
            'make_ai'      => 'Draw the GIF',
            'clip_pick'    => '🎬 Pick a clip from your gallery',
            'clip_start'   => 'Start at',
            'clip_len'     => 'How long?',
            'clip_err_type'=> 'That is not a video, pick a video from your gallery',
            'clip_err_read'=> "Couldn't read that clip, try another one",
            'next'         => 'Next ▶',
            'back'         => '◀ Back',
            'passenger'    => 'PASSENGER',
            'printing'     => 'Mello is printing your ticket…',
            'make_gif'     => 'Convert to GIF',
            'another_gif'  => 'Make another GIF',
        ],
    ],
];
