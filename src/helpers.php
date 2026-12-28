<?php

declare(strict_types=1);

namespace App;

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function shorten(?string $value): string
{
    $value ??= '';

    return mb_strlen($value, 'UTF-8') > 200 ? mb_substr($value, 0, 196, 'UTF-8') . '....' : $value;
}
