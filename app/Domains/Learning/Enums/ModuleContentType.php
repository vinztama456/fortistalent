<?php

namespace App\Domains\Learning\Enums;

enum ModuleContentType: string
{
    case VIDEO   = 'video';
    case ARTICLE = 'article';
    case TASK    = 'task';
    case QUIZ    = 'quiz';
}
