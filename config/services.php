<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'paystack' => [
        'public_key' => env('PAYSTACK_PUBLIC_KEY'),
        'secret_key' => env('PAYSTACK_SECRET_KEY'),
    ],

    'termii' => [
        'api_key' => env('TERMII_API_KEY'),
        'sender_id' => env('TERMII_SENDER_ID', 'N-Alert'),
    ],

    // Web Push (VAPID) keys, one keypair per deployment - generate with
    // `php artisan webpush:vapid-keys`. Left blank, WebPushService quietly
    // does nothing rather than erroring, the same way TermiiSmsService
    // behaves with no API key configured.
    'webpush' => [
        'vapid_public_key' => env('VAPID_PUBLIC_KEY'),
        'vapid_private_key' => env('VAPID_PRIVATE_KEY'),
        'vapid_subject' => env('VAPID_SUBJECT', env('APP_URL', 'http://localhost')),
    ],

    'twilio' => [
        'account_sid' => env('TWILIO_ACCOUNT_SID'),
        'auth_token' => env('TWILIO_AUTH_TOKEN'),
        'whatsapp_from' => env('TWILIO_WHATSAPP_FROM'),
        // Twilio Content Template SIDs (HXxxxxxxxx...), created and
        // approved in the Twilio console - required because these
        // reminders are business-initiated, not replies. Left blank,
        // WhatsApp sending for that reminder is silently skipped.
        'whatsapp_templates' => [
            'balance_reminder' => env('TWILIO_WHATSAPP_BALANCE_REMINDER_TEMPLATE_SID'),
            'theory_class_reminder' => env('TWILIO_WHATSAPP_THEORY_REMINDER_TEMPLATE_SID'),
            'theory_class_cancellation' => env('TWILIO_WHATSAPP_THEORY_CANCELLATION_TEMPLATE_SID'),
            'lead_follow_up' => env('TWILIO_WHATSAPP_LEAD_FOLLOWUP_TEMPLATE_SID'),
            'absence_check_in' => env('TWILIO_WHATSAPP_ABSENCE_CHECK_IN_TEMPLATE_SID'),
            'training_days_remaining' => env('TWILIO_WHATSAPP_TRAINING_DAYS_REMAINING_TEMPLATE_SID'),
            'training_period_expiring' => env('TWILIO_WHATSAPP_TRAINING_PERIOD_EXPIRING_TEMPLATE_SID'),
            'training_completed' => env('TWILIO_WHATSAPP_TRAINING_COMPLETED_TEMPLATE_SID'),
            'programme_upgrade_window' => env('TWILIO_WHATSAPP_PROGRAMME_UPGRADE_TEMPLATE_SID'),
            'certificate_ready' => env('TWILIO_WHATSAPP_CERTIFICATE_READY_TEMPLATE_SID'),
        ],
    ],

];
