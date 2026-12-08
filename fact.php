<?php
// Number to words conversion functions (same as before)
function numberToWordsFrUnder1000($number, &$dictionary) {
    if ($number < 0) return "moins " . numberToWordsFrUnder1000(abs($number), $dictionary);
    if ($number < 20) return $dictionary[$number];
    if ($number < 100) {
        $tens = floor($number / 10) * 10;
        $units = $number % 10;
        $et = ($units == 1 && $tens != 80) ? ' et ' : ' ';
        return $dictionary[$tens] . ($units ? $et . $dictionary[$units] : '');
    }
    $hundreds = floor($number / 100);
    $remainder = $number % 100;
    $cent = ($hundreds > 1) ? $dictionary[$hundreds] . ' cents' : 'cent';
    $space = ($remainder) ? ' ' : '';
    return $cent . $space . numberToWordsFrUnder1000($remainder, $dictionary);
}

//The actual function that does the conversion
function numberToWordsFr($number) {
    $dictionary = array(
        0 => 'zéro', 1 => 'un', 2 => 'deux', 3 => 'trois', 4 => 'quatre', 5 => 'cinq',
        6 => 'six', 7 => 'sept', 8 => 'huit', 9 => 'neuf', 10 => 'dix', 11 => 'onze',
        12 => 'douze', 13 => 'treize', 14 => 'quatorze', 15 => 'quinze', 16 => 'seize',
        17 => 'dix-sept', 18 => 'dix-huit', 19 => 'dix-neuf', 20 => 'vingt', 30 => 'trente',
        40 => 'quarante', 50 => 'cinquante', 60 => 'soixante', 70 => 'soixante-dix',
        80 => 'quatre-vingts', 90 => 'quatre-vingt-dix', 100 => 'cent', 1000 => 'mille',
        1000000 => 'million', 1000000000 => 'milliard'
    );

    if (!is_numeric($number)) {
        return "Erreur : Montant non valide";
    }

    if ($number < 0) return "moins " . numberToWordsFr(abs($number));

    if ($number == 0) return 'zéro';

    if ($number < 1000) {
        return numberToWordsFrUnder1000($number, $dictionary);
    }

    $million = floor($number / 1000000);
    $thousand = floor(($number % 1000000) / 1000);
    $units = $number % 1000;

    $result = '';

    if ($million > 0) {
        $result .= numberToWordsFr($million) . ' million';
        $result .= ($thousand > 0 || $units > 0) ? ' ' : '';
    }

    if ($thousand > 0) {
        $result .= numberToWordsFrUnder1000($thousand, $dictionary) . ' mille';
        $result .= ($units > 0) ? ' ' : '';
    }

    if ($units > 0) {
        $result .= numberToWordsFrUnder1000($units, $dictionary);
    }
    return $result;
}

// Database connection and data retrieval
include ('basededonnée.php');
$facture = $_GET['id'];

$stmt = $connexion->query("
SELECT DISTINCT *
FROM produit p
INNER JOIN facture f
WHERE p.ID_FACTURE = f.id AND f.id = $facture
");

// Initialize $client and $client2 to null
$client = null;
$client2 = null;

// Fetch facture data with proper error checking
$ok = $connexion->query("SELECT * FROM facture f WHERE f.id = $facture");
if ($ok) {
    $client = $ok->fetch_assoc();
    if ($client && isset($client['ID_CLIENT'])) {
        $client_id = $client['ID_CLIENT'];

        // Fetch client data with proper error checking
        $okey = $connexion->query("SELECT * FROM client WHERE id = $client_id");
        if ($okey) {
            $client2 = $okey->fetch_assoc();
        } else {
            echo "<!-- Error fetching client data: " . $connexion->error . " -->";
        }
    }
} else {
    echo "<!-- Error fetching facture data: " . $connexion->error . " -->";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>NTEE</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: white;
            color: #333;
            margin: 40px;
        }
        .header-container { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 2px solid #2c3e50; padding-bottom: 20px; }
        .logo-section { display: flex; align-items: center; gap: 20px; }
        .company-logo { max-width: 150px; height: auto; }
        .company-info { text-align: left; }
        .company-name { font-size: 24px; color: #2c3e50; margin: 0; text-transform: uppercase; }
        .invoice-meta { text-align: right; }
        .client-section { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 40px; }
        .client-box { background: #f8f9fa; padding: 20px; border-radius: 5px; }
        .client-title { color: #2c3e50; margin-top: 0; margin-bottom: 15px; }
        .invoice-table { width: 100%; border-collapse: collapse; margin: 30px 0; }
        .invoice-table th { background-color: #2c3e50; color: white; padding: 15px; text-align: left; }
        .invoice-table td { padding: 15px; border-bottom: 1px solid #ddd; }
        .invoice-table tr:nth-child(even) { background-color: #f9f9f9; }
        .total-row { background-color: #e8f5e9 !important; font-weight: bold; }
        .invoice-footer { margin-top: 50px; padding-top: 30px; border-top: 2px solid #2c3e50; display: flex; justify-content: space-between; }
        .signature { text-align:right; }
        .footer-note { margin-top: 20px; padding: 15px; border-top: 1px solid #ddd; text-align: center; font-style: italic; }
    .footer2{
margin-left:auto;
display:block;
margin-right: 10px;
margin-top: 30px;
margin-bottom: 30px

    }
    .footer3{
        margin-left:auto;
display:block;

margin-top: 30px;
margin-bottom: 30px
    }
    .signature-container {
    text-align: right;
    margin: 30px 10px 30px 0; /* Top Right Bottom Left */
}

.footer2, .footer3 {
    margin: 70px 0; /* Spacing between lines */
}
.print-button {
    bottom: 20px;
    right: 20px;
    padding: 12px 25px;
    background-color: #2c3e50;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    margin-left:auto;
    display:block;
    margin-right: 50%;
    
}

.print-button:hover {
    background-color: #1a252f;
}

/* Print Styles */
@media print {
    .print-button {
        display: none;
    }
    
}
.signature{
    text-align:right;
}
    </style>
</head>
<body>

<!-- <div class="header-container">
    <div class="logo-section">
        <img src="ntee.JPG" alt="Company Logo" class="company-logo">
        <div class="company-info">
            <h1 class="company-name">NTEE, Ltd.</h1>
            <p>Avenue Wanko<br>Tamdja-Bafoussam, Cameroun<br>Tel:<br> +237 233 44 30 54<br>
            +237 676 48 99 87<br>+237 694 35 72 22</p>
        </div>
    </div> -->
    <div class="invoice-meta">
        <h2>FACTURE</h2>
        <p>Date: <?php echo ($client && isset($client['dates'])) ? $client['dates'] : 'N/A'; ?></p>
        <p>Ref:.....................</p>
    </div>
</div>

<div class="client-section">
    <div class="client-box">
        <h3 class="client-title">Client</h3>
        <p><strong>Nom:</strong> <?php echo ($client2 && isset($client2['nom'])) ? $client2['nom'] : 'N/A'; ?></p>
        <p><strong>Contact:</strong> <?php echo ($client2 && isset($client2['contact'])) ? $client2['contact'] : 'N/A'; ?></p>
    </div>
    <div class="client-box">
        <h3 class="client-title">Détails</h3>
        <p><strong>Objet:</strong> <?php echo ($client && isset($client['OBJET'])) ? $client['OBJET'] : 'N/A'; ?></p>
    </div>
</div>

<table class="invoice-table">
    <thead>
        <tr>
            <th>n°</th>
            <th>désignation</th>
            <th>Quantité</th>
            <th>PU</th>
            <th>montant</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $counter = 1;
        $total = 0;
        while($produit = $stmt->FETCH_ASSOC()) {
            $montant = $produit['Quantité'] * $produit['PU'];
            $total += $montant;
        ?>
        <tr>
            <td><?php echo $counter++; ?></td>
            <td><?php echo $produit['designation']; ?></td>
            <td><?php echo number_format($produit['Quantité'], 0); ?></td>
            <td><?php echo number_format($produit['PU'], 0); ?> CFA</td>
            <td><?php echo number_format($montant, 0); ?> CFA</td>
        </tr>
        <?php } ?>
    </tbody>
    <tfoot>
        <tr class="total-row">
            <td colspan="4">TOTAL</td>
            <td><?php echo number_format($total, 0); ?> CFA</td>
        </tr>
    </tfoot>
</table>

<!-- ... rest of the HTML ... -->

<div class="footer-note">
    <p>Arrêté la présente facture à la somme de
    <?php
    if(isset($total) && is_numeric($total)) {
        echo '<b>' . ucfirst(numberToWordsFr($total)) . ' CFA</b>';
    } else {
        echo "Montant non disponible";
    }
    ?>
    toutes taxes comprises.</p>
</div>

<!-- Signature container aligned to the right -->
<div class="signature-container">
    <div class="footer2">La coordinatrice NTEE, Ltd.</div>
    <div class="footer3">Mme MTOPI MIREILLE</div>
</div>

<button class="print-button" onclick="window.print()">Imprimer</button>

</body>
</html>
