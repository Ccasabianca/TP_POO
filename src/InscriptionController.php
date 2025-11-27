<?php

namespace CCasa\TP_POO;

class InscriptionController extends AbstractFormController
{
    private UserRepository $repo;
    private FormValidator $validator;

    public function __construct(UserRepository $repo, FormValidator $validator)
    {
        $this->repo = $repo;
        $this->validator = $validator;
    }

    protected function processForm(array $postData): void
    {
        $pseudo = trim($postData['pseudo'] ?? '');
        $email = trim($postData['email'] ?? '');
        $password = trim($postData['password'] ?? '');
        $passwordConfirm = trim($postData['password_confirm'] ?? '');

        $this->errors = $this->validator->validateRegistration($pseudo, $email, $password, $passwordConfirm);

        if (!empty($this->errors)) return;

        if ($this->repo->exists($pseudo)) {
            $this->errors[] = "Ce pseudo est déjà utilisé.";
            return;
        }

        $user = new User($pseudo, $email, $password);
        if ($this->repo->insert($user)) {
            $this->success = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
        } else {
            $this->errors[] = "Erreur interne lors de l'inscription.";
        }
    }
}
