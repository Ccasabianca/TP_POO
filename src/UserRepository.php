<?php

namespace CCasa\TP_POO;

use PDO;

class UserRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function exists(string $pseudo): bool
    {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE pseudo = ?");
        $stmt->execute([$pseudo]);
        return (bool) $stmt->fetch();
    }

    public function insert(User $user): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO users (pseudo, email, password)
            VALUES (:pseudo, :email, :password)
        ");
        return $stmt->execute([
            'pseudo' => $user->getPseudo(),
            'email' => $user->getEmail(),
            'password' => $user->getHashedPassword()
        ]);
    }

    public function findByPseudo(string $pseudo): ?User
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE pseudo = ?");
        $stmt->execute([$pseudo]);
        $data = $stmt->fetch();
        return $data ? User::fromDatabase($data['pseudo'], $data['email'], $data['password']) : null;
    }
}
