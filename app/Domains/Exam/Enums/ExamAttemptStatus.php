<?php

namespace App\Domains\Exam\Enums;

enum ExamAttemptStatus
{
    case NOT_STARTED;
    case IN_PROGRESS;
    case FINISHED;
}
