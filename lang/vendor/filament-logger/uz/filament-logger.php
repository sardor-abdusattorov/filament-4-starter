<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'Administratsiya',
    'nav.log.label' => 'Faoliyat jurnali',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'resource.label.log' => 'Jurnal yozuvi',
    'resource.label.logs' => 'Faoliyat jurnali',
    'resource.label.user' => 'Foydalanuvchi',
    'resource.label.subject' => 'Obyekt',
    'resource.label.subject_type' => 'Obyekt turi',
    'resource.label.description' => 'Tavsif',
    'resource.label.type' => 'Tur',
    'resource.label.event' => 'Voqea',
    'resource.label.risk' => 'Xavf',
    'resource.label.logged_at' => 'Vaqti',
    'resource.label.search' => 'Qidiruv',
    'resource.placeholder.search' => 'Tavsif, obyekt, foydalanuvchi yoki teglar bo\'yicha qidiruv',
    'resource.label.properties' => 'Xususiyatlar',
    'resource.label.old' => 'Eski',
    'resource.label.new' => 'Yangi',
    'resource.label.old_value' => 'Eski qiymat',
    'resource.label.new_value' => 'Yangi qiymat',
    'resource.label.properties_hint' => 'Kalit yoki qiymat bo\'lishi mumkin',
    'resource.label.old_attributes' => 'Eski atribut yoki qiymat: ',
    'resource.label.new_attributes' => 'Yangi atribut yoki qiymat: ',
    'nav.export_presets.label' => 'Eksport shablonlari',
    'resource.label.export_preset' => 'Eksport shabloni',
    'resource.label.export_presets' => 'Eksport shablonlari',
    'resource.label.changes' => 'O\'zgarishlar',
    'resource.label.date_preset' => 'Davr',

    /*
    |--------------------------------------------------------------------------
    | Tabs
    |--------------------------------------------------------------------------
    */

    'tab.all' => 'Barcha faoliyat',
    'tab.high_risk' => 'Yuqori xavf',
    'tab.destructive' => 'O\'chirishlar',
    'tab.auth_issues' => 'Kirish muammolari',
    'tab.failed_logins' => 'Muvaffaqiyatsiz kirishlar',
    'tab.destructive_recent' => 'So\'nggi o\'chirishlar',
    'tab.auth_anomalies' => 'Kirish anomaliyalari',

    /*
    |--------------------------------------------------------------------------
    | Stored values
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'Yuqori',
    'risk.medium' => 'O\'rta',
    'risk.low' => 'Past',

    'log_name.resource' => 'Resurs',
    'log_name.model' => 'Model',
    'log_name.access' => 'Avtorizatsiya',
    'log_name.notification' => 'Bildirishnoma',
    'log_name.custom' => 'Boshqa',

    'event.created' => 'Yaratish',
    'event.updated' => 'O\'zgartirish',
    'event.deleted' => 'O\'chirish',
    'event.force_deleted' => 'Butunlay o\'chirish',
    'event.restored' => 'Tiklash',
    'event.replicated' => 'Nusxalash',
    'event.login' => 'Kirish',
    'event.logout' => 'Chiqish',
    'event.failed_login' => 'Muvaffaqiyatsiz kirish',
    'event.lockout' => 'Bloklash',
    'event.password_reset' => 'Parolni tiklash',
    'event.two_factor_recovery' => '2FA tiklash',
    'event.sent' => 'Yuborildi',
    'event.failed' => 'Yuborish xatosi',

    /*
    |--------------------------------------------------------------------------
    | Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'Faoliyat sharhi',
    'widget.overview.total' => 'Jami voqealar',
    'widget.overview.total_description' => 'So\'nggi :days kun',
    'widget.overview.high_risk' => 'Yuqori xavf',
    'widget.overview.high_risk_description' => 'Yuqori xavfli harakatlar aniqlandi',
    'widget.overview.failed_logins' => 'Muvaffaqiyatsiz kirishlar',
    'widget.overview.failed_logins_description' => 'Autentifikatsiya xatolari',
    'widget.overview.unique_actors' => 'Noyob foydalanuvchilar',
    'widget.overview.unique_actors_description' => 'Turli tashabbuskorlar',
    'widget.trend.heading' => 'Faoliyat dinamikasi',
    'widget.trend.dataset' => 'Faoliyat',
    'widget.top_users.heading' => 'Eng faol foydalanuvchilar',
    'widget.top_events.heading' => 'Eng ko\'p voqealar',
    'widget.events_dataset' => 'Voqealar',
    'widget.high_risk.heading' => 'Yuqori xavfli harakatlar',
    'widget.high_risk.dataset' => 'Yuqori xavfli voqealar',

    /*
    |--------------------------------------------------------------------------
    | Playbooks
    |--------------------------------------------------------------------------
    */

    'playbook.all_activity' => 'Barcha faoliyat',
    'playbook.high_risk_incidents' => 'Yuqori xavfli hodisalar',
    'playbook.auth_anomalies' => 'Kirishdagi anomaliyalar',
    'playbook.failed_logins' => 'Muvaffaqiyatsiz kirishlar',
    'playbook.destructive_actions' => 'O\'chirishlar',

    /*
    |--------------------------------------------------------------------------
    | Date presets
    |--------------------------------------------------------------------------
    */

    'date_preset.today' => 'Bugun',
    'date_preset.last_24_hours' => 'So\'nggi 24 soat',
    'date_preset.last_7_days' => 'So\'nggi 7 kun',
    'date_preset.last_30_days' => 'So\'nggi 30 kun',
    'date_preset.this_month' => 'Shu oy',

    /*
    |--------------------------------------------------------------------------
    | Actions and fields
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'Tekshiruv ssenariylari',
    'action.export' => 'Eksport',
    'action.export_csv' => 'CSV ga eksport',
    'action.export_json' => 'JSON ga eksport',
    'action.export_csv_preset' => 'CSV ga eksport (shablon)',
    'action.export_json_preset' => 'JSON ga eksport (shablon)',
    'action.save_export_preset' => 'Eksport shablonini saqlash',
    'field.preset' => 'Shablon',
    'field.key' => 'Kalit',
    'field.label' => 'Nomi',
    'field.icon' => 'Belgi',
    'field.columns' => 'Ustunlar',
    'field.created' => 'Yaratilgan',


    /*
    |--------------------------------------------------------------------------
    | Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'Eksport navbatga qo\'yildi',
    'export.queued_body' => 'Eksport fayli tayyorlanmoqda. Tayyor bo\'lganda xabar beramiz.',
    'export.ready_title' => 'Jurnal eksporti tayyor',
    'export.ready_body' => 'Eksport qilingan qatorlar: :rows.',
    'export.failed_title' => 'Jurnalni eksport qilib bo\'lmadi',
    'export.failed_body' => 'Faylni yaratib bo\'lmadi. Tafsilotlar ilova logida.',
    'export.download' => 'Yuklab olish',

    /*
    |--------------------------------------------------------------------------
    | Panel texts: rebuilt descriptions, properties, diff
    |--------------------------------------------------------------------------
    */

    'event.notification_sent' => 'Bildirishnoma yuborildi',
    'event.notification_failed' => 'Bildirishnoma yuborilmadi',
    'display.change' => ':model — :event',
    'display.by' => ':description (:user)',
    'display.access.login' => ':user tizimga kirdi',
    'display.access.logout' => ':user tizimdan chiqdi',
    'display.access.failed_login' => ':user tizimga kira olmadi',
    'display.access.failed_login_anonymous' => 'Tizimga kirishga muvaffaqiyatsiz urinish',
    'display.access.lockout_anonymous' => 'Ko\'p urinishdan so\'ng kirish bloklandi',
    'display.access.password_reset' => ':user parolini tikladi',
    'display.access.two_factor_recovery' => ':user 2FA zaxira kodidan foydalandi',
    'display.notification_sent' => '«:notification» bildirishnomasi yuborildi',
    'display.notification_sent_to' => '«:notification» bildirishnomasi yuborildi: :recipient',
    'display.notification_failed' => '«:notification» bildirishnomasini yuborib bo\'lmadi',
    'display.notification_failed_to' => '«:notification» bildirishnomasini yuborib bo\'lmadi: :recipient',
    'property.id' => 'ID',
    'property.ip' => 'IP-manzil',
    'property.user_agent' => 'User-Agent',
    'property.guard' => 'Guard',
    'property.identifiers' => 'Kirish ma\'lumotlari',
    'property.risk_reasons' => 'Xavf sabablari',
    'property.used_recovery_code' => 'Zaxira kod ishlatildi',
    'property.is_published' => 'Saytda ko\'rsatish',
    'property.category' => 'Kategoriya',
    'property.avatar_url' => 'Avatar',
    'property.guard_name' => 'Guard',
    'diff.size' => ':lines qator · :chars belgi',
    'diff.identical' => 'O\'zgarmagan maydonlar: :count',
    'diff.omitted' => 'Ko\'rsatilmagan maydonlar: :count',
];
