<?php
include "includes/db.php";

$melding = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $voornaam = $_POST["voornaam"];
    $tussenvoegsel = $_POST["tussenvoegsel"];
    $achternaam = $_POST["achternaam"];
    $geboortedatum = $_POST["geboortedatum"];
    $straatnaam_nummer = $_POST["straatnaam_nummer"];
    $postcode = $_POST["postcode"];
    $woonplaats = $_POST["woonplaats"];
    $akkoord = isset($_POST["akkoord_voorwaarden"]) ? 1 : 0;

    if (
        !empty($voornaam) &&
        !empty($achternaam) &&
        !empty($geboortedatum) &&
        !empty($straatnaam_nummer) &&
        !empty($postcode) &&
        !empty($woonplaats) &&
        $akkoord == 1
    ) {
        $sql = "INSERT INTO nieuwsbrief_aanvragen 
        (voornaam, tussenvoegsel, achternaam, geboortedatum, straatnaam_nummer, postcode, woonplaats, akkoord_voorwaarden)
        VALUES 
        ('$voornaam', '$tussenvoegsel', '$achternaam', '$geboortedatum', '$straatnaam_nummer', '$postcode', '$woonplaats', '$akkoord')";

        if (mysqli_query($conn, $sql)) {
            $melding = "Je gegevens zijn opgeslagen.";
        } else {
            $melding = "Er is iets misgegaan: " . mysqli_error($conn);
        }
    } else {
        $melding = "Vul alle verplichte velden in en ga akkoord met de voorwaarden.";
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Nieuwsbrief aanvragen</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Nieuwsbrief aanvragen</h1>

<?php if (!empty($melding)) { ?>
    <p class="melding"><?php echo $melding; ?></p>
<?php } ?>

<form method="POST" action="">
    <label>Voornaam *</label>
    <input type="text" name="voornaam" required>

    <label>Tussenvoegsel</label>
    <input type="text" name="tussenvoegsel">

    <label>Achternaam *</label>
    <input type="text" name="achternaam" required>

    <label>Geboortedatum *</label>
    <input type="date" name="geboortedatum" required>

    <label>Straatnaam met nummer *</label>
    <input type="text" name="straatnaam_nummer" required>

    <label>Postcode *</label>
    <input type="text" name="postcode" required>

    <label>Woonplaats *</label>
    <input type="text" name="woonplaats" required>

    <label class="checkbox">
        <input type="checkbox" name="akkoord_voorwaarden" required>
        Ik ga akkoord met de voorwaarden *
    </label>

    <button type="submit">Verzenden</button>
</form>

</body>
</html>