<?php

namespace App\Service;

class VerificationCode
{
    public function get(): string
    {
        $code = '';

        for ($i = 0; $i < 8; $i++) {
            $code .= mt_rand(0, 9);
        }

        return $code;
    }
}
