<?php
require_once __DIR__ . "/../lib/session.php";
require_once __DIR__ . "/../lib/pdo.php";
require_once __DIR__ . "/../lib/user.php";

// Un utilisateur déjà connecté n'a pas besoin de s'inscrire
if (isUserConnected()) {
    header('location: mes-listes.php');
    exit();
}

$errors = [];

if (isset($_POST['registerUser'])) {
    // Récupération et validation des données
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validation de l'email
    if (empty($email)) {
        $errors[] = "L'email est requis";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'email n'est pas valide";
    }

    // Validation du mot de passe
    if (empty($password)) {
        $errors[] = "Le mot de passe est requis";
    } elseif (strlen($password) < 6) {
        $errors[] = "Le mot de passe doit contenir au moins 6 caractères";
    }

    // Si aucune erreur, créer l'utilisateur
    if (empty($errors)) {
        // Le pseudonyme est obligatoire en base : on utilise la partie avant le @ de l'email
        $nickname = strstr($email, '@', true);

        $user = createUser($pdo, $nickname, $email, $password);

        if ($user) {
            // Inscription réussie, connecter l'utilisateur automatiquement
            session_regenerate_id(true);
            $_SESSION['user'] = $user;
            header('location: mes-listes.php');
            exit();
        } else {
            $errors[] = "Cet email est déjà utilisé";
        }
    }
}

require_once __DIR__ . "/../templates/header.php";
?>

<div class="container col-xxl-8 px-4 py-5">
    <h1>Créer un compte</h1>

    <?php
    foreach ($errors as $error) { ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($error); ?>
        </div>
    <?php }
    ?>

    <form action="" method="post">
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control"
                value="<?= htmlspecialchars($_POST['email'] ?? ''); ?>" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="password" name="password" id="password" class="form-control" minlength="6" required>
            <small class="form-text text-muted">Le mot de passe doit contenir au moins 6 caractères</small>
        </div>

        <input type="submit" name="registerUser" value="S'inscrire" class="btn btn-primary">
    </form>

    <div class="mt-3">
        <p>Déjà un compte ? <a href="../login.php">Se connecter</a></p>
    </div>
</div>

<?php require_once __DIR__ . "/../templates/footer.php" ?>
