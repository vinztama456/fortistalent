<?php

namespace App\Domains\Hiring\Enums;

enum ApplicationStatus: string
{
    case APPLIED   = 'applied';
    case LEARNING  = 'learning';
    case EXAM      = 'exam';
    case INTERVIEW = 'interview';
    case FINAL     = 'final';
}
