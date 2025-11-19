<?php

namespace App\Service;

class ObfuscateEmail
{
    public function __construct(private readonly string $email) {}

    public function get(): string
    {
        $emailParts = explode('@', $this->email);

        $obfuscatedEmail = substr($emailParts[0], 0, 1);
        $obfuscatedEmail .= str_repeat('*', strlen($emailParts[0]) - 2);
        $obfuscatedEmail .= substr($emailParts[0], -1);
        $obfuscatedEmail .= '@';
        $obfuscatedEmail .= substr($emailParts[1], 0, 1);
        $obfuscatedEmail .= str_repeat('*', strlen($emailParts[1]) - 2);
        $obfuscatedEmail .= substr($emailParts[1], -1);

        return $obfuscatedEmail;
    }
}
