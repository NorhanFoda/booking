<?php

namespace App\Constants;

enum ResponseStatusConstants: string
{
    case SUCCESS = 'success';
    case ERROR = 'error';
    case FAILED = 'failed';
}
