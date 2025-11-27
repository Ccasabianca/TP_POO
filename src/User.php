<?php

namespace CCasa\TP_POO;

class User
{
    private string $pseudo;
    private string $email;
    private string $password;

    public function __construct(string $pseudo, string $email, string $plainPassword)
    {
        $this->pseudo = $pseudo;
        $this->email = $email;
        $this->setPassword($plainPassword);
    }

    public function getPseudo(): string
    {
        return $this->pseudo;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function getHashedPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): void
    {
        $this->password = password_hash($password, PASSWORD_ARGON2ID);
    }

    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->password);
    }

    public static function fromDatabase(string $pseudo, string $email, string $hashedPassword): self
    {
        $user = new self($pseudo, $email, '');
        $user->password = $hashedPassword;
        return $user;
    }
}
