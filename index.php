<?php
session_start();
$user = ["name" => "Oliver", "prenom" => "thomas", "email" => "oliver-thomas@live.fr", "password" => "Azerty12@"];
$errors = [];
$regexMail = '/^[\w.%+-]+@[\w.-]+\.[a-z]{2,}/i';
$regexPrenomNom = '/^[a-z\-]+$/i';
$regexTel = '/^\d{10}$/';
$regexMessage = '/^.+$/';
$regexPassword = '/^(?=.*\d)(?=.*[^a-zA-Z\d]).{8,}$/';


if (isset($_POST["email"]) && isset($_POST["password"])) {
    if (!preg_match($regexMail, $_POST["email"])) {
        $errors["email"] = "mail non conforme";
    }

    if (!preg_match($regexPassword, $_POST['password'])) {
        $errors["password"] = "password non conforme";
    }
    if (empty($errors)) {
        if ($_POST["email"] == $user["email"] && $_POST["password"] == $user["password"]) {
            $_SESSION["user"] = $user;
            header('Location: ./dashboard.php');
        } else {
            $errors["identifiants"] = "les identifiants ne correspondent pas";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
</head>

<body>
    <header>
        <h1>Connexion</h1>
    </header>
    <main>
        <p>
            <?= isset($errors["identifiants"]) ? $errors["identifiants"] : "" ?>
        </p>
        <form method="post">
            <div>
                <label for="email">Adress Mail</label>
                <input type="text" id="email" name="email">
                <p>
                    <?= isset($errors["email"]) ? $errors["email"] : "" ?>
                </p>
            </div>
            <div>
                <label for="password">Password</label>
                <input type="password" id="password" name="password">
                <p>
                    <?= isset($errors["password"]) ? $errors["password"] : "" ?>
                </p>
            </div>
            <button>Valider</button>
        </form>
    </main>
</body>

</html>