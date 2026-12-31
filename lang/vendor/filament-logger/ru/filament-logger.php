<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'Администрирование',
    'nav.log.label' => 'Журнал активности',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'resource.label.log' => 'Запись журнала',
    'resource.label.logs' => 'Журнал активности',
    'resource.label.user' => 'Пользователь',
    'resource.label.subject' => 'Объект',
    'resource.label.subject_type' => 'Тип объекта',
    'resource.label.description' => 'Описание',
    'resource.label.type' => 'Тип',
    'resource.label.event' => 'Событие',
    'resource.label.risk' => 'Риск',
    'resource.label.logged_at' => 'Время',
    'resource.label.search' => 'Поиск',
    'resource.placeholder.search' => 'Поиск по описанию, объекту, пользователю или тегам',
    'resource.label.properties' => 'Свойства',
    'resource.label.old' => 'Было',
    'resource.label.new' => 'Стало',
    'resource.label.old_value' => 'Прежнее значение',
    'resource.label.new_value' => 'Новое значение',
    'resource.label.properties_hint' => 'Можно указать ключ или значение',
    'resource.label.old_attributes' => 'Прежний атрибут или значение: ',
    'resource.label.new_attributes' => 'Новый атрибут или значение: ',
    'nav.export_presets.label' => 'Пресеты экспорта',
    'resource.label.export_preset' => 'Пресет экспорта',
    'resource.label.export_presets' => 'Пресеты экспорта',
    'resource.label.changes' => 'Изменения',
    'resource.label.date_preset' => 'Период',

    /*
    |--------------------------------------------------------------------------
    | Tabs
    |--------------------------------------------------------------------------
    */

    'tab.all' => 'Вся активность',
    'tab.high_risk' => 'Высокий риск',
    'tab.destructive' => 'Удаления',
    'tab.auth_issues' => 'Проблемы входа',
    'tab.failed_logins' => 'Неудачные входы',
    'tab.destructive_recent' => 'Недавние удаления',
    'tab.auth_anomalies' => 'Аномалии входа',

    /*
    |--------------------------------------------------------------------------
    | Stored values
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'Высокий',
    'risk.medium' => 'Средний',
    'risk.low' => 'Низкий',

    'log_name.resource' => 'Ресурс',
    'log_name.model' => 'Модель',
    'log_name.access' => 'Доступ',
    'log_name.notification' => 'Уведомление',
    'log_name.custom' => 'Прочее',

    'event.created' => 'Создание',
    'event.updated' => 'Изменение',
    'event.deleted' => 'Удаление',
    'event.force_deleted' => 'Полное удаление',
    'event.restored' => 'Восстановление',
    'event.replicated' => 'Копирование',
    'event.login' => 'Вход',
    'event.logout' => 'Выход',
    'event.failed_login' => 'Неудачный вход',
    'event.lockout' => 'Блокировка',
    'event.password_reset' => 'Сброс пароля',
    'event.two_factor_recovery' => 'Восстановление 2FA',
    'event.sent' => 'Отправлено',
    'event.failed' => 'Ошибка отправки',

    /*
    |--------------------------------------------------------------------------
    | Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'Обзор активности',
    'widget.overview.total' => 'Всего событий',
    'widget.overview.total_description' => 'За последние :days дн.',
    'widget.overview.high_risk' => 'Высокий риск',
    'widget.overview.high_risk_description' => 'Обнаружено действий с высоким риском',
    'widget.overview.failed_logins' => 'Неудачные входы',
    'widget.overview.failed_logins_description' => 'Ошибки аутентификации',
    'widget.overview.unique_actors' => 'Уникальных пользователей',
    'widget.overview.unique_actors_description' => 'Различных инициаторов действий',
    'widget.trend.heading' => 'Динамика активности',
    'widget.trend.dataset' => 'Активность',
    'widget.top_users.heading' => 'Топ пользователей',
    'widget.top_events.heading' => 'Топ событий',
    'widget.events_dataset' => 'События',
    'widget.high_risk.heading' => 'Действия с высоким риском',
    'widget.high_risk.dataset' => 'События высокого риска',

    /*
    |--------------------------------------------------------------------------
    | Playbooks
    |--------------------------------------------------------------------------
    */

    'playbook.all_activity' => 'Вся активность',
    'playbook.high_risk_incidents' => 'Инциденты высокого риска',
    'playbook.auth_anomalies' => 'Аномалии входа',
    'playbook.failed_logins' => 'Неудачные входы',
    'playbook.destructive_actions' => 'Удаления',

    /*
    |--------------------------------------------------------------------------
    | Date presets
    |--------------------------------------------------------------------------
    */

    'date_preset.today' => 'Сегодня',
    'date_preset.last_24_hours' => 'Последние 24 часа',
    'date_preset.last_7_days' => 'Последние 7 дней',
    'date_preset.last_30_days' => 'Последние 30 дней',
    'date_preset.this_month' => 'Этот месяц',

    /*
    |--------------------------------------------------------------------------
    | Actions and fields
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'Сценарии проверки',
    'action.export' => 'Экспорт',
    'action.export_csv' => 'Экспорт в CSV',
    'action.export_json' => 'Экспорт в JSON',
    'action.export_csv_preset' => 'Экспорт в CSV (пресет)',
    'action.export_json_preset' => 'Экспорт в JSON (пресет)',
    'action.save_export_preset' => 'Сохранить пресет экспорта',
    'field.preset' => 'Пресет',
    'field.key' => 'Ключ',
    'field.label' => 'Название',
    'field.icon' => 'Иконка',
    'field.columns' => 'Колонки',
    'field.created' => 'Создан',


    /*
    |--------------------------------------------------------------------------
    | Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'Экспорт поставлен в очередь',
    'export.queued_body' => 'Файл экспорта готовится. Мы сообщим, когда он будет готов.',
    'export.ready_title' => 'Экспорт журнала готов',
    'export.ready_body' => 'Выгружено строк: :rows.',
    'export.failed_title' => 'Не удалось выгрузить журнал',
    'export.failed_body' => 'Не удалось сформировать файл. Подробности — в логе приложения.',
    'export.download' => 'Скачать',

    /*
    |--------------------------------------------------------------------------
    | Panel texts: rebuilt descriptions, properties, diff
    |--------------------------------------------------------------------------
    */

    'event.notification_sent' => 'Уведомление отправлено',
    'event.notification_failed' => 'Ошибка отправки уведомления',
    'display.change' => ':model — :event',
    'display.by' => ':description (:user)',
    'display.access.login' => ':user вошёл в систему',
    'display.access.logout' => ':user вышел из системы',
    'display.access.failed_login' => ':user: неудачная попытка входа',
    'display.access.failed_login_anonymous' => 'Неудачная попытка входа',
    'display.access.lockout_anonymous' => 'Вход заблокирован после нескольких неудачных попыток',
    'display.access.password_reset' => ':user сменил(а) пароль через сброс',
    'display.access.two_factor_recovery' => ':user использовал(а) резервный код 2FA',
    'display.notification_sent' => 'Уведомление «:notification» отправлено',
    'display.notification_sent_to' => 'Уведомление «:notification» отправлено: :recipient',
    'display.notification_failed' => 'Не удалось отправить уведомление «:notification»',
    'display.notification_failed_to' => 'Не удалось отправить уведомление «:notification»: :recipient',
    'property.id' => 'ID',
    'property.ip' => 'IP-адрес',
    'property.user_agent' => 'User-Agent',
    'property.guard' => 'Guard',
    'property.identifiers' => 'Данные входа',
    'property.risk_reasons' => 'Причины риска',
    'property.used_recovery_code' => 'Использован резервный код',
    'property.is_published' => 'Показывать на сайте',
    'property.category' => 'Категория',
    'property.avatar_url' => 'Аватар',
    'property.guard_name' => 'Guard',
    'diff.size' => ':lines стр. · :chars симв.',
    'diff.identical' => 'Поля без изменений: :count',
    'diff.omitted' => 'Полей не показано: :count',
];
