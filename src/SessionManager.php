<?php

namespace CCasa\TP_POO;

class SessionManager
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function set(string $key, $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function get(string $key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }

    public function isLoggedIn(): bool
    {
        return !empty($this->get('connected_user'));
    }

    public function login(array $userData): void
    {
        $this->set('connected_user', $userData);
        $this->set('logged_in', true);
    }
}
