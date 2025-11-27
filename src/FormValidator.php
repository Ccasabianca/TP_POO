<?php

namespace CCasa\TP_POO;

class FormValidator
{
    private array $errors = [];

    public function validateRegistration(string $pseudo, string $email, string $password, string $passwordConfirm): array
    {
        if (empty($pseudo) || empty($email) || empty($password) || empty($passwordConfirm)) {
            $this->errors[] = "Tous les champs sont requis.";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = "L'email n'est pas valide.";
        }

        if (strlen($pseudo) < 4 || strlen($pseudo) > 20) {
            $this->errors[] = "Le pseudo doit contenir entre 4 et 20 caractères.";
        }

        if (strlen($password) < 6) {
            $this->errors[] = "Le mot de passe doit contenir au moins 6 caractères.";
        }

        if ($password !== $passwordConfirm) {
            $this->errors[] = "Les mots de passe ne correspondent pas.";
        }

        return $this->errors;
    }
}
