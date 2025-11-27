<?php

namespace CCasa\TP_POO;

class Config
{
    private static array $settings = [
        'db_host' => 'localhost',
        'db_name' => 'db_poo',
        'db_user' => 'root',
        'db_password' => ''
    ];


    public static function get(string $key, $default = null)
    {
        return self::$settings[$key] ?? $default;
    }
}
