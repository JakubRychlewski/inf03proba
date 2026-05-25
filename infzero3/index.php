<?php 
session_start();
$error = "";
if (isset($_POST["zapisz"])) {
    $imie = trim(htmlspecialchars($_POST["imie_nazwisko"]));
    $email = trim(htmlspecialchars($_POST["email"]));
    $rola = trim(htmlspecialchars($_POST["rola"]));
$errors = [];

if (isset($_POST["zapisz"])) {
    $imie = trim($_POST["imie_nazwisko"]);
    $email = trim($_POST["email"]);
    $rola = trim($_POST["rola"]);
    
    if (strlen($imie) <= 5) {
        $errors[] = "Imię i nazwisko musi mieć więcej niż 5 znaków.";
    }
    
    if (strlen($email) === 0) {
        $errors[] = "Adres e-mail nie może być pusty.";
    }
    
    if (strlen($rola) === 0) {
        $errors[] = "Musisz wybrać rolę na konferencji.";
    }
    
    if (!isset($_POST["regulamin"])) {
        $errors[] = "Musisz zaakceptować regulamin.";
    }
    
if (empty($errors)) {
        $_SESSION['uczestnik'] = [
            'imie_nazwisko' => $imie,
            'email' => $email,
            'rola' => $rola
        ];
        $success_message = "Rejestracja przebiegła pomyślnie! Witamy, " . htmlspecialchars($imie);
        $imie = $email = $rola = "";
        $regulamin = false;
    }
}
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arkusz próbny INF03</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="error"><?php 
    foreach ($errors as $error): ?>
    <li style="color:red"><?php echo htmlspecialchars($error); ?></li>
    <?php endforeach; ?>
    <?php if (empty($errors)):?>
        <li style="color:green"><?php echo $success_message; ?></li>
    <?php endif;?>

</div>

    <form method="post">
        Podaj imie i nazwisko: <input type="text" name="imie_nazwisko" id="imie_nazwisko"><br>
        Podaj adres e-mail: <input type="email" name="email" id="email"><br>
        Rola na konferencji: 
        <select name="rola" id="rola">
            <option value="">-- Wybierz opcję --</option>
            <option value="sluchacz">Słuchacz</option>
            <option value="prelegent">Prelegent</option>
            <option value="sponsor">Sponsor</option>
        </select><br>
        Zaznaczając to akceptuje regulamin: <input type="checkbox" name="regulamin" id="regulamin"><br>
        <button type="submit" name="zapisz">Zarejestruj</button>
    </form>
    
</body>
</html>


