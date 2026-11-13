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
        'Lelo' => 'Lelo: the girl from the 2nd reference image — chibi pixel-art girl with long straight dark-brown hair, big dark eyes, pale skin with pink cheeks, a black long-sleeve dress with a white collar and white ribbon bow, white socks and black shoes. Keep her look exactly like the reference.',
        'Loki' => 'Loki: the boy from the 2nd reference image — chibi pixel-art boy with messy dark-brown hair, big dark eyes, pale skin, a black leather jacket over a black shirt, black ripped jeans and black shoes. Keep his look exactly like the reference.',
    ],

    // الطاقم: مين يطلع في الـGIF + صوره المرجعية
    'crews' => [
        'lelo' => ['chars' => ['Mello', 'Lelo'], 'refs' => ['images/mello-ref.png', 'images/lelo-ref.png']],
        'loki' => ['chars' => ['Mello', 'Loki'], 'refs' => ['images/loki-ref.png']],   // بدون صورة Mello عشان ما ترسم المركبة الفضائية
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
        'size'    => '1536x1024',   // صفين × 3 لقطات = 6 لقطات أنعم
        'timeout' => 150,
        // صورة Lelo المرجعية: تنرسل للذكاء الاصطناعي عشان يرسمها نفس الشكل
        'references' => ['images/mello-ref.png', 'images/lelo-ref.png'],
    ],

    // وين تنحفظ الصور: 'public' محلياً، وعلى Laravel Cloud اسم الـ bucket disk
    'disk' => env('TICKET_DISK', 'public'),

    // أسئلة البرومبت — chips = اقتراحات سريعة
    'questions' => [
        'lelo' => [
            'ar' => [
                'action' => ['q' => 'وش الفكرة؟ وش يصير بين Mello و Lelo؟', 'chips' => ['Mello و Lelo يرقصون', 'Mello و Lelo يطيرون بين النجوم']],
                'world'  => ['q' => 'وين يصير المشهد؟', 'chips' => ['غرفة نوم مريحة', 'على سطح القمر']],
                'style'  => ['q' => 'وش الستايل الفني؟', 'chips' => ['بكسل آرت', 'رسم كرتوني']],
            ],
            'en' => [
                'action' => ['q' => 'What happens between Mello and Lelo?', 'chips' => ['Mello and Lelo dancing', 'Mello and Lelo flying among the stars']],
                'world'  => ['q' => 'Where does it happen?', 'chips' => ['A cozy bedroom', 'On the moon']],
                'style'  => ['q' => 'Which art style?', 'chips' => ['Pixel art', 'Cartoon']],
            ],
        ],
        'loki' => [
            'ar' => [
                'game'  => ['q' => 'وش يسوون Loki و Mello؟', 'chips' => ['سباق سيارات', 'يلعبون كورة']],
                'place' => ['q' => ['سباق سيارات' => 'وين سباق السيارات؟', 'يلعبون كورة' => 'وين يلعبون كورة؟'],
                            'chips' => ['سباق سيارات' => ['سباق سيارات بالشارع', 'سباق سيارات على القمر'], 'يلعبون كورة' => ['في الملعب', 'في الفضاء']]],
            ],
            'en' => [
                'game'  => ['q' => 'What are Loki & Mello doing?', 'chips' => ['Car race', 'Playing football']],
                'place' => ['q' => ['Car race' => 'Where is the car race?', 'Playing football' => 'Where do they play football?'],
                            'chips' => ['Car race' => ['Car race on the street', 'Car race on the moon'], 'Playing football' => ['In the stadium', 'In space']]],
            ],
        ],
    ],

    'text' => [
        'ar' => [
            'title'        => 'من خيال إلى انطلاقة و ميلو',
            'kicker'       => "FROM IMAGINATION TO ENTELAQA & MELLO",
            'headline'     => 'من خيال إلى انطلاقة و ميلو',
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
            'crew_title'   => 'تعرّف على الطاقم ✦',
            'crew_sub'     => 'الطاقم بياخذك في رحلة من ثلاث محطات',
            'trip'         => 'الرحلة',
            'crew_mello'   => 'تطبع لك تذكرة الانطلاق',
            'crew_lelo'    => 'تسألك عن خيالك',
            'crew_loki'    => 'يولّد لك الـGIF',
            'trip1'        => 'الرحلة ١ · طباعة التذكرة',
            'trip2'        => 'الرحلة ٢ · الأسئلة',
            'trip3'        => 'الرحلة ٣ · Loki يولّد',
            'gen_wait'     => 'Loki يولّد الـGIF حقك…',
            'gen_error'    => 'صار خطأ في توليد الصورة، جرّب مرة ثانية أو غيّر البرومبت شوي',
            'gen_off'      => 'التوليد مو مفعّل (ما فيه مفتاح API)، طلعت لك الصورة الافتراضية',
            'too_many'     => 'استنى شوي قبل ما تولّد بطاقة ثانية ⏳',
            'copy_prompt'  => 'نسخ البرومبت',
            'download_gif' => 'تحميل GIF',
            'lello_hi'     => 'أهلاً يا :name',
            'mode_lelo'    => 'اصنع GIF مع Lelo و Mello',
            'mode_loki'    => 'اصنع GIF مع Loki و Mello',
            'clip_title'   => 'حوّل مقطعك لـ GIF',
            'mode_clip'    => 'حوّل مقطعك لـ GIF',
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
            'title'        => "From Imagination to Entelaqa & Mello",
            'kicker'       => "FROM IMAGINATION TO ENTELAQA & MELLO",
            'headline'     => "From Imagination to Entelaqa & Mello",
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
            'crew_title'   => 'Meet the crew ✦',
            'crew_sub'     => 'The crew takes you on a three-stop trip',
            'trip'         => 'Trip',
            'crew_mello'   => 'prints your launch ticket',
            'crew_lelo'    => 'asks about your imagination',
            'crew_loki'    => 'generates your GIF',
            'trip1'        => 'Trip 1 · Ticket printing',
            'trip2'        => 'Trip 2 · Questions',
            'trip3'        => 'Trip 3 · Loki generates',
            'gen_wait'     => 'Loki is generating your GIF…',
            'gen_error'    => 'Image generation failed, try again or tweak your prompt',
            'gen_off'      => 'Generation is off (no API key), showing the default art',
            'too_many'     => 'Wait a moment before generating another pass ⏳',
            'copy_prompt'  => 'Copy prompt',
            'download_gif' => 'Download GIF',
            'lello_hi'     => 'Hi :name',
            'mode_lelo'    => 'Make a GIF with Lelo & Mello',
            'mode_loki'    => 'Make a GIF with Loki & Mello',
            'clip_title'   => 'Turn your clip into a GIF',
            'mode_clip'    => 'Turn your clip into a GIF',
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
