<?php
    if ( empty($_POST) ) {
        echo "<p>Formularul este gol.</p>";
        exit;
    }
    $cod_conurs = "CONC2026";
    // Nume validare
    $nume_prenume = $_POST['nume_prenume'] ?? '';
    $regex_pattern_name = "/^[A-Z][a-z]+([ -][A-Z][a-z]+)*$/";
    if( !$nume_prenume || !preg_match($regex_pattern_name, $nume_prenume) ){
        echo "<p>Numele introdus nu e valid sau nu e deloc!</p>";
        exit;
    }
    // Data validare
    $data = $_POST['data'] ?? '';
    $azi = new DateTime();
    $azi->setTime(0, 0, 0);
    $data_nasterii = new DateTime($data);
    $data_nasterii->setTime(0, 0, 0);
    if ($data_nasterii > $azi) {
        echo "<p>Concurentul s-a nascut dupa ziua de azi!</p>";
        exit;
    }
    // Clasa validare
    $clasa = $_POST['clasa'] ?? '';
    $clasa_int = (int)$clasa;
    if( $clasa_int < 9 || $clasa_int > 12 ){
        echo "<p>Concurentul e intr-o clasa care ori nu exista, ori nu e la liceu!</p>";
        exit;
    }
    $judet = $_POST['judet'] ?? '';

    //Verificare parola
    $parola            = $_POST['parola'] ?? '';
    $confirmare_parola = $_POST['confirmare_parola'] ?? '';
    if ( $parola !== $confirmare_parola ) {
        echo "<p>Parolele introduse nu coincid!</p>";
        exit;
    }
    // Vericare email
    $email             = $_POST['email'] ?? '';
    if ( !filter_var($email, FILTER_VALIDATE_EMAIL) ){
        echo "<p>Email-ul este introdus gresit!</p>";
        exit;
    }
    $telefon           = $_POST['telefon'] ?? '';
    $sectiune          = $_POST['sectiune'] ?? '';
    $limbaje           = $_POST['limbaje'] ?? [];
    $tricou            = $_POST['tricou'] ?? '';
    $insotitori        = $_POST['insotitori'] ?? '';
    $observatii        = $_POST['observatii'] ?? '';
    
    // Verificare GDPR
    $gdpr = $_POST['gdpr'] ?? '';
    if ( !$gdpr ){
        echo "Nu putem afisa informatii fara acordul GDPR";
        exit;
    }

?>

<table>
    <tr>
        <th>Camp</th>
        <th>Valoare</th>
    </tr>
    <tr>
        <td>Nume si prenume</td>
        <td><?= htmlspecialchars($nume_prenume) ?></td>
    </tr>
    <tr>
        <td>Data nasterii</td>
        <td><?= htmlspecialchars($data) ?></td>
    </tr>
    <tr>
        <td>Clasa</td>
        <td><?= htmlspecialchars($clasa) ?></td>
    </tr>
    <tr>
        <td>Judet</td>
        <td><?= htmlspecialchars($judet) ?></td>
    </tr>
    <tr>
        <td>Parola cont</td>
        <td><?= htmlspecialchars($parola) ?></td>
    </tr>
    <tr>
        <td>Confirmare parola</td>
        <td><?= htmlspecialchars($confirmare_parola) ?></td>
    </tr>
    <tr>
        <td>Email</td>
        <td><?= htmlspecialchars($email) ?></td>
    </tr>
    <tr>
        <td>Telefon</td>
        <td><?= htmlspecialchars($telefon) ?></td>
    </tr>
    <tr>
        <td>Sectiune</td>
        <td><?= htmlspecialchars($sectiune) ?></td>
    </tr>
    <tr>
        <td>Limbaje cunoscute</td>
        <td><?= htmlspecialchars(is_array($limbaje) ? implode(', ', $limbaje) : $limbaje) ?></td>
    </tr>
    <tr>
        <td>Marime tricou</td>
        <td><?= htmlspecialchars($tricou) ?></td>
    </tr>
    <tr>
        <td>Numar insotitori</td>
        <td><?= htmlspecialchars($insotitori) ?></td>
    </tr>
    <tr>
        <td>Mentiuni speciale</td>
        <td><?= htmlspecialchars($observatii) ?></td>
    </tr>
    <tr>
        <td>Acord GDPR</td>
        <td><?= htmlspecialchars($gdpr) ?></td>
    </tr>
    <tr>
        <td>Cod concurs</td>
        <td><?= htmlspecialchars($cod_conurs) ?></td>
    </tr>
</table>
<br>

<table style="border: 1px solid black;">
    <tr>
        <th>Camp</th>
        <th>Metoda de validare</th>
    </tr>
    <tr>
        <td>Nume si prenume</td>
        <td>verificam caracterele utilizate in nume, iar daca acesta contine caractere nevalide(cifre, caractere speciale, etc) il respingem</td>
    </tr>
    <tr>
        <td>Data nasterii</td>
        <td>verificam daca concurentul a introdus o data care inca nu a existat. o mica imbunatatire ar fi sa verificam daca data macar exista(ex: 31 feb)</td>
    </tr>
    <tr>
        <td>Clasa</td>
        <td>verificam daca elevul este la liceu</td>
    </tr>
    <tr>
        <td>Judet</td>
        <td>verificam daca elevul a ales din lista de judete</td>
    </tr>
    <tr>
        <td>Parole</td>
        <td>verificam daca parolele coincid</td>
    </tr>
    <tr>
        <td>Email</td>
        <td>verificam daca email-ul respecta formatul standard %@%</td>
    </tr>
    <tr>
        <td>GDPR</td>
        <td>verificam daca user-ul a acceptat gdpr-ul</td>
    </tr>


</table>
