<?php

require_once 'src/config/database.php';

if ($_SERVER["REQUEST_METHOD"]=== "POST"){

    $nom = $_POST["nom" ];
    $email = $_POST["email"];
    $password = $_POST["password"];

    $nom = trim($nom);
    $email = trim($email);

    if(empty($nom) || empty($email) || empty($password)){
        $error = "Tous les champs sont obligatoires";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Email invalide";
    }
    $sqlCheck = "SELECT user_id FROM users WHERE email = :email";

    $stmtCheck = $pdo->prepare($sqlCheck);

    $stmtCheck->execute([
        ':email' => $email
    ]);

    $userExist = $stmtCheck->fetch();

if ($userExist) {
    $error = "Cet email existe déjà";
} elseif (!isset($error)) {

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (nom, email, password_hash)
            VALUES (:nom, :email, :password)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':nom' => $nom,
        ':email' => $email,
        ':password' => $hash
    ]);

    header("Location: conecter.php");
    exit;
}
}






?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillNest - Register</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #07142e, #10295a);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            padding: 20px;
        }

        .register-card {
            width: 100%;
            max-width: 450px;
            padding: 35px;
            background: rgba(20, 38, 75, 0.9);
            border: 1px solid #334e7e;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
        }

        .logo {
            width: 65px;
            height: 65px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border-radius: 18px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 26px;
            font-weight: bold;
        }

        h1 {
            text-align: center;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #94a3b8;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 14px;
            background: #0b1935;
            border: 1px solid #334e7e;
            border-radius: 10px;
            color: white;
            outline: none;
        }

        input:focus {
            border-color: #3b82f6;
        }

        input::placeholder {
            color: #64748b;
        }

        button {
            width: 100%;
            padding: 15px;
            background: #2563eb;
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background: #1d4ed8;
        }

        .error-message {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid #ef4444;
            color: #f87171;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #94a3b8;
        }

        a {
            color: #60a5fa;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="register-card">

        <div class="logo">SN</div>

        <h1>Create Account</h1>
        <p class="subtitle">Rejoignez la plateforme SkillNest</p>

        <form method="POST" action="register.php">

            <?php if (isset($error)): ?>
                <p class="error-message">
                    <?= htmlspecialchars($error) ?>
                </p>
            <?php endif; ?>

            <div class="form-group">
                <label for="name">Full Name</label>
                <input
                    name="nom"
                    type="text"
                    id="name"
                    placeholder="Votre nom complet"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    name="email"
                    type="email"
                    id="email"
                    placeholder="exemple@email.com"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    name="password"
                    type="password"
                    id="password"
                    placeholder="Votre mot de passe"
                    required
                >
            </div>

            <button type="submit">Créer mon compte</button>

        </form>

        <p class="login-link">
            Vous avez déjà un compte ?
            <a href="conecter.php">Se connecter</a>
        </p>

    </div>

</body>
</html>
