<?php
$host = 'localhost';
$db   = 'madeb_enquete';
$user = 'root';
$pass = ''; 
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);


    $elements_sec = isset($_POST['elements_notes_sec']) ? implode(", ", $_POST['elements_notes_sec']) : "Aucun";
    $infos_tres_text = isset($_POST['infos_tres']) ? implode(", ", $_POST['infos_tres']) : "Aucun";

    $sql = "INSERT INTO enquete_madeb (
        repondant, paroisse_id, poste, 
        a_cahier_sec, outil_remplacement_sec, anciennete_sec, elements_notes, 
        frequence_maj_sec, bien_conserve_sec, formation_sec, problemes_sec, 
        temps_recherche, perte_trace, complication_passation, 
        a_cahier_tres, outil_remplacement_tres, qui_remplit_tres, infos_consignees, 
        frequence_maj_tres, verification_aumonier, consultation_libre, 
        difficultes_tres, avantages_cahier, solde_correspond, 
        justification_depenses, transparence_note, 
        trop_complexe, meilleure_planification, manque_formation_frein
    ) VALUES (
        ?, ?, ?, 
        ?, ?, ?, ?, 
        ?, ?, ?, ?, 
        ?, ?, ?, 
        ?, ?, ?, ?, 
        ?, ?, ?, 
        ?, ?, ?, 
        ?, ?, 
        ?, ?, ?
    )";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $_POST['repondant'],
        $_POST['paroisse_id'],
        $_POST['poste'],
        // Secrétariat
        $_POST['a_cahier_sec'],
        $_POST['outil_remplacement_sec'] ?? '',
        $_POST['anciennete_sec'] ?? '',
        $elements_sec,
        $_POST['frequence_maj_sec'] ?? '',
        $_POST['bien_conserve_sec'] ?? '',
        $_POST['formation_sec'] ?? 'Non',
        $_POST['problemes_sec'] ?? '',
        $_POST['temps_recherche'] ?? '',
        $_POST['perte_trace'] ?? 'Non',
        $_POST['complication_passation'] ?? '',
        // Trésorerie
        $_POST['a_cahier_tres'],
        $_POST['outil_remplacement_tres'] ?? '',
        $_POST['qui_remplit_tres'] ?? '',
        $infos_tres_text, 
        $_POST['frequence_maj_tres'] ?? '',
        $_POST['verif_comptes'] ?? '',
        $_POST['consultation_libre'] ?? 'Non',
        $_POST['difficultes_tres'] ?? '',
        $_POST['avantages_cahier'] ?? '',
        $_POST['solde_correspond'] ?? '',
        $_POST['justification_depenses'] ?? '',
        $_POST['transparence_note'] ?? 3,
        // Analyse
        $_POST['trop_complexe'] ?? '',
        $_POST['meilleure_planification'] ?? '',
        $_POST['manque_formation_frein'] ?? ''
    ]);


    header("Location: success.php");
    exit();

} catch (PDOException $e) {
    die("Erreur lors de l'enregistrement : " . $e->getMessage());
}
?>