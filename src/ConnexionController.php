<?php

namespace CCasa\TP_POO;

class ConnexionController extends AbstractFormController
{
    private UserRepository $repo;
    private SessionManager $session;

    public function __construct(UserRepository $repo, SessionManager $session)
    {
        $this->repo = $repo;
        $this->session = $session;
    }

    protected function processForm(array $postData): void
    {
        $pseudo = trim($postData['pseudo'] ?? '');
        $password = trim($postData['password'] ?? '');

        $user = $this->repo->findByPseudo($pseudo);

        if ($user && $user->verifyPassword($password)) {
            $this->session->login([
                'pseudo' => $user->getPseudo(),
                'email'  => $user->getEmail()
            ]);
            $this->success = "Connexion réussie. Bienvenue, $pseudo !";
        } else {
            $this->errors[] = "Pseudo ou mot de passe incorrect.";
        }
    }
}
