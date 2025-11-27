<?php
require_once __DIR__ . '/vendor/autoload.php';

use CCasa\TP_POO\UserRepository;
use CCasa\TP_POO\SessionManager;
use CCasa\TP_POO\ConnexionController;

$session = new SessionManager();

$repo = new UserRepository();
$controller = new ConnexionController($repo, $session);

$controller->handleRequest();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6 mx-auto">
                <h1>Connexion</h1>

                <?php if (!empty($controller->errors)): ?>
                    <div class="alert alert-danger">
                        <ul>
                            <?php foreach ($controller->errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ($controller->success): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($controller->success) ?></div>
                <?php endif; ?>

                <form action="" method="post">
                    <div class="mb-3">
                        <label for="pseudo" class="form-label">Pseudo</label>
                        <input type="text" class="form-control" id="pseudo" name="pseudo"
                            value="<?= htmlspecialchars($_POST['pseudo'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Se connecter</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>