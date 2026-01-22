<?php

namespace App\Domains\Evaluation\Enums;

enum FinalDecisionType: string
{
    case HIRED    = 'hired';
    case REJECTED = 'rejected';
}
