<?php

namespace App\Enums;

enum UserRole : string
{
    case SUBSCRIBER = 'subscriber';
    case ADMINISTRATOR = 'administrator';
}
