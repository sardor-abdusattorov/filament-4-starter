<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation & Resource
    |--------------------------------------------------------------------------
    */

    'nav.group' => 'Administration',
    'nav.log.label' => 'Activity Log',
    'nav.log.icon' => 'heroicon-o-clipboard-document-list',
    'resource.label.log' => 'Activity log',
    'resource.label.logs' => 'Activity logs',
    'resource.label.user' => 'User',
    'resource.label.subject' => 'Subject',
    'resource.label.subject_type' => 'Subject type',
    'resource.label.description' => 'Description',
    'resource.label.type' => 'Type',
    'resource.label.event' => 'Event',
    'resource.label.risk' => 'Risk',
    'resource.label.logged_at' => 'Logged At',
    'resource.label.search' => 'Search',
    'resource.placeholder.search' => 'Search description, subject, user or tags',
    'resource.label.properties' => 'Properties',
    'resource.label.old' => 'Old',
    'resource.label.new' => 'New',
    'resource.label.old_value' => 'Old Value',
    'resource.label.new_value' => 'New Value',
    'resource.label.properties_hint' => 'Can be key or value',
    'resource.label.old_attributes' => 'Old Attribute or Value: ',
    'resource.label.new_attributes' => 'New Attribute or Value: ',
    'nav.export_presets.label' => 'Export presets',
    'resource.label.export_preset' => 'Export preset',
    'resource.label.export_presets' => 'Export presets',
    'resource.label.changes' => 'Changes',
    'resource.label.date_preset' => 'Period',

    /*
    |--------------------------------------------------------------------------
    | Tabs
    |--------------------------------------------------------------------------
    */

    'tab.all' => 'All Activity',
    'tab.high_risk' => 'High Risk',
    'tab.destructive' => 'Deletes',
    'tab.auth_issues' => 'Auth Issues',
    'tab.failed_logins' => 'Failed Logins',
    'tab.destructive_recent' => 'Recent Destructive',
    'tab.auth_anomalies' => 'Auth Anomalies',

    /*
    |--------------------------------------------------------------------------
    | Stored values
    |--------------------------------------------------------------------------
    */

    'risk.high' => 'High',
    'risk.medium' => 'Medium',
    'risk.low' => 'Low',

    'log_name.resource' => 'Resource',
    'log_name.model' => 'Model',
    'log_name.access' => 'Access',
    'log_name.notification' => 'Notification',
    'log_name.custom' => 'Custom',

    'event.created' => 'Created',
    'event.updated' => 'Updated',
    'event.deleted' => 'Deleted',
    'event.force_deleted' => 'Force Deleted',
    'event.restored' => 'Restored',
    'event.replicated' => 'Replicated',
    'event.login' => 'Login',
    'event.logout' => 'Logout',
    'event.failed_login' => 'Failed Login',
    'event.lockout' => 'Lockout',
    'event.password_reset' => 'Password Reset',
    'event.two_factor_recovery' => 'Two Factor Recovery',
    'event.sent' => 'Sent',
    'event.failed' => 'Failed',

    /*
    |--------------------------------------------------------------------------
    | Widgets
    |--------------------------------------------------------------------------
    */

    'widget.overview.heading' => 'Activity Overview',
    'widget.overview.total' => 'Total Activity',
    'widget.overview.total_description' => 'Last :days days',
    'widget.overview.high_risk' => 'High Risk',
    'widget.overview.high_risk_description' => 'High-risk actions detected',
    'widget.overview.failed_logins' => 'Failed Logins',
    'widget.overview.failed_logins_description' => 'Authentication failures',
    'widget.overview.unique_actors' => 'Unique Actors',
    'widget.overview.unique_actors_description' => 'Distinct causers recorded',
    'widget.trend.heading' => 'Activity Trend',
    'widget.trend.dataset' => 'Activity',
    'widget.top_users.heading' => 'Top Users',
    'widget.top_events.heading' => 'Top Events',
    'widget.events_dataset' => 'Events',
    'widget.high_risk.heading' => 'High-Risk Actions',
    'widget.high_risk.dataset' => 'High-Risk Events',

    /*
    |--------------------------------------------------------------------------
    | Playbooks
    |--------------------------------------------------------------------------
    */

    'playbook.all_activity' => 'All activity',
    'playbook.high_risk_incidents' => 'High-risk incidents',
    'playbook.auth_anomalies' => 'Sign-in anomalies',
    'playbook.failed_logins' => 'Failed sign-ins',
    'playbook.destructive_actions' => 'Destructive actions',

    /*
    |--------------------------------------------------------------------------
    | Date presets
    |--------------------------------------------------------------------------
    */

    'date_preset.today' => 'Today',
    'date_preset.last_24_hours' => 'Last 24 hours',
    'date_preset.last_7_days' => 'Last 7 days',
    'date_preset.last_30_days' => 'Last 30 days',
    'date_preset.this_month' => 'This month',

    /*
    |--------------------------------------------------------------------------
    | Actions and fields
    |--------------------------------------------------------------------------
    */

    'action.playbooks' => 'Playbooks',
    'action.export' => 'Export',
    'action.export_csv' => 'Export CSV',
    'action.export_json' => 'Export JSON',
    'action.export_csv_preset' => 'Export CSV (preset)',
    'action.export_json_preset' => 'Export JSON (preset)',
    'action.save_export_preset' => 'Save export preset',
    'field.preset' => 'Preset',
    'field.key' => 'Key',
    'field.label' => 'Label',
    'field.icon' => 'Icon',
    'field.columns' => 'Columns',
    'field.created' => 'Created',

    /*
    |--------------------------------------------------------------------------
    | Descriptions
    |--------------------------------------------------------------------------
    */

    'log.description' => ':model :event',
    'log.description_by' => ':description by :user',

    /*
    |--------------------------------------------------------------------------
    | Exports
    |--------------------------------------------------------------------------
    */

    'export.queued_title' => 'Export queued',
    'export.queued_body' => 'Your export is being generated. You will be notified when it is ready.',
    'export.ready_title' => 'Your activity export is ready',
    'export.ready_body' => ':rows rows exported.',
    'export.failed_title' => 'Activity export failed',
    'export.failed_body' => 'The export could not be generated. Check the application log for details.',
    'export.download' => 'Download',

    /*
    |--------------------------------------------------------------------------
    | Panel texts: rebuilt descriptions, properties, diff
    |--------------------------------------------------------------------------
    */

    'event.notification_sent' => 'Notification sent',
    'event.notification_failed' => 'Notification failed',
    'display.change' => ':model :event',
    'display.by' => ':description by :user',
    'display.access.login' => ':user signed in',
    'display.access.logout' => ':user signed out',
    'display.access.failed_login' => ':user failed to sign in',
    'display.access.failed_login_anonymous' => 'Failed sign-in attempt',
    'display.access.lockout_anonymous' => 'Sign-in locked after too many attempts',
    'display.access.password_reset' => ':user reset their password',
    'display.access.two_factor_recovery' => ':user used a two-factor recovery code',
    'display.notification_sent' => ':notification notification sent',
    'display.notification_sent_to' => ':notification notification sent to :recipient',
    'display.notification_failed' => ':notification notification failed',
    'display.notification_failed_to' => ':notification notification to :recipient failed',
    'property.id' => 'ID',
    'property.ip' => 'IP address',
    'property.user_agent' => 'User-Agent',
    'property.guard' => 'Guard',
    'property.identifiers' => 'Sign-in data',
    'property.risk_reasons' => 'Risk reasons',
    'property.used_recovery_code' => 'Recovery code used',
    'property.is_published' => 'Show on site',
    'property.category' => 'Category',
    'property.avatar_url' => 'Avatar',
    'property.guard_name' => 'Guard',
    'diff.size' => ':lines L · :chars C',
    'diff.identical' => 'Same value on both sides: :count',
    'diff.omitted' => 'Fields not shown: :count',
];
