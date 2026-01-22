<?php

namespace App\Domains\Exam\Enums;

enum QuestionType: string
{
    case MCQ   = 'mcq';
    case ESSAY = 'essay';
    case CASE  = 'case';
}
