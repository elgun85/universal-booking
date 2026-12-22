<?php

namespace App\Enums;

enum NotificationChannel: string
{
    case Telegram = 'telegram';
    case WhatsApp = 'whatsapp';
    case Email = 'email';
    case SMS = 'sms';
}
