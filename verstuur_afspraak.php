<?php
// Database-instellingen (let op: dit is niet veilig voor productie!)
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "part2_db";

// 1. DATABASE CONNECTIE
$conn = new mysqli($servername, $username, $password, $dbname);

// Check verbinding
if ($conn->connect_error) {
    // Dit geeft de fout alleen aan de gebruiker. In een productiesetting logt u dit in plaats van het te tonen.
    die("Verbinding mislukt: " . $conn->connect_error);
}

// 2. GEGEVENS UIT FORMULIER ONTVANGEN (gebruik de Nederlandse namen)
// htmlspecialchars() wordt gebruikt ter voorkoming van XSS-aanvallen.
$naam = htmlspecialchars($_POST['naam']);
$email = htmlspecialchars($_POST['email']);
$telefoon = htmlspecialchars($_POST['telefoon']);
$datum = htmlspecialchars($_POST['datum']);
$tijd = htmlspecialchars($_POST['tijd']);
$bericht = htmlspecialchars($_POST['bericht']);

// 3. DATABASE INVOER (VEILIGHEID: GEBRUIK PREPARED STATEMENTS)
// De '?' zijn placeholders. Dit voorkomt SQL-injectie.
$sql = "INSERT INTO afspraken (naam, email, telefoon, datum, tijd, bericht) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
     echo "Database voorbereidingsfout: " . $conn->error;
} else {
     // 'ssssss' staat voor de datatypes van de 6 variabelen (allemaal strings)
     $stmt->bind_param("ssssss", $naam, $email, $telefoon, $datum, $tijd, $bericht);

     if ($stmt->execute()) {
         
         // 4. E-MAIL VERZENDING (Logica van send_mail.php, uitgebreid)

         // Vul uw gewenste ontvangstadres in
         $to = "renspartouns@icloud.com"; // Het e-mailadres uit uw send_mail.php
         $subject = "NIEUWE AFSPRAAK: " . $naam; // Maak het onderwerp duidelijker
         
         $body = "
         Er is een nieuwe afspraak aangevraagd via de website:
         
         Naam: $naam
         Email: $email
         Telefoon: $telefoon
         
         Voorkeursdatum: $datum
         Voorkeurstijd: $tijd

         Bericht:
         $bericht
         ";

         // Headers voor de e-mail
         $headers = "From: noreply@part2interim.nl\r\n";
         $headers .= "Reply-To: $email\r\n";

         // Verstuur de e-mail
         if (mail($to, $subject, $body, $headers)) {
             // Succesbericht als alles goed is gegaan
             echo "Afspraak succesvol opgeslagen en e-mail verstuurd!";
         } else {
             // Foutmelding bij de e-mail (database-opslag was wel gelukt)
             echo "Afspraak succesvol opgeslagen, maar de e-mail kon niet worden verstuurd.";
         }

     } else {
         // Fout bij het uitvoeren van de database query
         echo "Fout bij opslaan database: " . $stmt->error;
     }

     $stmt->close();
}

$conn->close();
?>