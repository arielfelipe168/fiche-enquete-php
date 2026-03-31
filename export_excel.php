<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=madeb_enquete;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "SELECT e.*, p.nom as nom_paroisse 
              FROM enquete_madeb e 
              LEFT JOIN paroisses p ON e.paroisse_id = p.id 
              ORDER BY e.id ASC";
    
    $stmt = $pdo->query($query);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$data) {
        die("Aucune donnée à exporter.");
    }

    $filename = "Resultats_Enquete_MADEB_" . date('Y-m-d') . ".xls";
    
    header("Content-Type: application/vnd.ms-excel; charset=utf-8");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Pragma: no-cache");
    header("Expires: 0");

    echo '<table border="1">';
    
    echo '<tr>';
    foreach (array_keys($data[0]) as $col) {
        echo '<th style="background-color: #DCE6F1;">' . ucwords(str_replace('_', ' ', $col)) . '</th>';
    }
    echo '</tr>';

    foreach ($data as $row) {
        echo '<tr>';
        foreach ($row as $value) {
            echo '<td>' . htmlspecialchars($value) . '</td>';
        }
        echo '</tr>';
    }
    echo '</table>';

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>