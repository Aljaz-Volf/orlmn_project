<?php
// Preverimo, katero stran želimo prikazati
$stran = isset($_GET['stran']) ? $_GET['stran'] : 'index';
$podstran = isset($_GET['podstran']) ? $_GET['podstran'] : null;

// Določimo datoteko za vključitev glede na zahteve
switch ($stran) {
    case 'klub':
        if ($podstran === 'dodaj_ekipo') {
            $datoteka = '../php_html/dodaj_ekipo.html.php'; // Dodajanje ekip
        } elseif ($podstran === 'izbrisi_ekipo') {
            $datoteka = '../php_html/izbrisi_ekipo.html.php'; // Brisanje ekip
        } else {
            $datoteka = '../php_html/klubB.html.php'; // Privzeta stran za klube
        }
        break;

    case 'lestvica':
        if ($podstran === 'dodaj_ekipo') {
            $datoteka = '../php_html/dodaj_ekipo.html.php'; // Dodajanje ekip
        } else {
            $datoteka = '../php_html/lestvica.html.php'; // Prikaz lestvice
        }
        break;

    case 'strelci':
        if ($podstran === 'dodaj_strelca') {
            $datoteka = '../php_html/dodaj_strelca.html.php'; // Dodajanje ekip
        } elseif ($podstran === 'dodaj_gole') {
            $datoteka = '../php_html/dodaj_gole.html.php'; // Brisanje ekip
        } else {
            $datoteka = '../php_html/strelci.html.php'; // Privzeta stran za klube
        }
        break;

    default:
        $datoteka = '../php_html/index.html.php'; // Privzeta stran (domov)
        break;
}

// Uporabimo določeno datoteko za prikaz vsebine
include $datoteka;
?>
