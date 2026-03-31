<?php

session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

try {
    $pdo = new PDO("mysql:host=localhost;dbname=madeb_enquete;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "SELECT e.*, p.nom as nom_paroisse 
              FROM enquete_madeb e 
              LEFT JOIN paroisses p ON e.paroisse_id = p.id 
              ORDER BY e.id DESC";
    $resultats = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);

    $stat_sec = $pdo->query("SELECT a_cahier_sec, COUNT(*) as nb FROM enquete_madeb GROUP BY a_cahier_sec")->fetchAll(PDO::FETCH_KEY_PAIR);
    
    $stat_transp = $pdo->query("SELECT p.nom, AVG(e.transparence_note) as moyenne 
                                FROM enquete_madeb e 
                                JOIN paroisses p ON e.paroisse_id = p.id 
                                GROUP BY p.nom")->fetchAll(PDO::FETCH_KEY_PAIR);

    $stat_formation = $pdo->query("SELECT formation_sec, COUNT(*) as nb FROM enquete_madeb GROUP BY formation_sec")->fetchAll(PDO::FETCH_KEY_PAIR);

} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - MADEB</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #f1f3f5; font-family: 'Segoe UI', sans-serif; }
        .stat-card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); height: 100%; transition: transform 0.2s; }
        .table-card { background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-top: 30px; }
        h5 { color: #495057; font-weight: 600; margin-bottom: 20px; text-align: center; border-bottom: 2px solid #f8f9fa; padding-bottom: 10px; }
        .navbar { background: linear-gradient(90deg, #0d6efd 0%, #0042a5 100%); }
        .modal-body h6 { color: #0d6efd; border-bottom: 1px solid #dee2e6; padding-bottom: 5px; margin-top: 15px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark mb-4 shadow-sm">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1"><i class="bi bi-bar-chart-line"></i> Analyse de Mémoire - MADEB</span>
        <div class="d-flex align-items-center">
            <a href="export_excel.php" class="btn btn-light btn-sm me-2"><i class="bi bi-file-earmark-excel"></i> Télécharger Excel</a>
            <a href="index.php" class="btn btn-outline-light btn-sm me-3">Formulaire</a>
            <div class="vr me-3 text-white"></div>
            <a href="logout.php" class="btn btn-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container-fluid px-4">
    
    <div class="row g-4">
        <div class="col-md-4"><div class="stat-card"><h5>Cahier de Secrétariat</h5><canvas id="chartSec"></canvas></div></div>
        <div class="col-md-4"><div class="stat-card"><h5>Moyenne Transparence / 5</h5><canvas id="chartTransp"></canvas></div></div>
        <div class="col-md-4"><div class="stat-card"><h5>Encadreurs Formés (Sec)</h5><canvas id="chartFormation"></canvas></div></div>
    </div>

    <div class="table-card mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="text-start m-0 border-0">📋 Détail des réponses collectées</h5>
            <span class="badge bg-primary rounded-pill"><?= count($resultats) ?> réponse(s)</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Paroisse</th>
                        <th>Répondant</th>
                        <th>Cahier Sec.</th>
                        <th>Cahier Très.</th>
                        <th>Transparence</th>
                        <th>Détails</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($resultats)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Aucune donnée disponible</td></tr>
                    <?php else: ?>
                        <?php foreach($resultats as $row): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['nom_paroisse'] ?? 'N/A') ?></strong></td>
                            <td><?= htmlspecialchars($row['repondant']) ?> <br><small class="text-muted"><?= htmlspecialchars($row['poste']) ?></small></td>
                            <td><span class="badge <?= ($row['a_cahier_sec']=='Oui')?'bg-success':'bg-danger'?>"><?= $row['a_cahier_sec']?></span></td>
                            <td><span class="badge <?= ($row['a_cahier_tres']=='Oui')?'bg-success':'bg-danger'?>"><?= $row['a_cahier_tres']?></span></td>
                            <td>
                                <div class="d-flex align-items-center" style="min-width: 100px;">
                                    <span class="me-2 fw-bold"><?= $row['transparence_note'] ?></span>
                                    <div class="progress w-100" style="height: 6px;">
                                        <div class="progress-bar bg-primary" style="width: <?= ($row['transparence_note']/5)*100 ?>%"></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modal<?= $row['id'] ?>">
                                    <i class="bi bi-eye"></i> Voir tout
                                </button>
                            </td>
                        </tr>

                        <div class="modal fade" id="modal<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Réponse de <?= htmlspecialchars($row['repondant']) ?> (<?= htmlspecialchars($row['nom_paroisse']) ?>)</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <h6>I. Informations Générales</h6>
                                        <p><strong>Poste :</strong> <?= htmlspecialchars($row['poste']) ?></p>

                                        <h6>II. Secrétariat</h6>
                                        <p><strong>Cahier présent :</strong> <?= $row['a_cahier_sec'] ?></p>
                                        <p><strong>Outil remplacement :</strong> <?= htmlspecialchars($row['outil_remplacement_sec'] ?: 'N/A') ?></p>
                                        <p><strong>Utilisé depuis :</strong> <?= $row['anciennete_sec'] ?></p>
                                        <p><strong>Éléments notés :</strong> <?= htmlspecialchars($row['elements_notes']) ?></p>
                                        <p><strong>Fréquence MAJ :</strong> <?= $row['frequence_maj_sec'] ?></p>
                                        <p><strong>Bien conservé :</strong> <?= $row['bien_conserve_sec'] ?></p>
                                        <p><strong>Formation reçue :</strong> <?= $row['formation_sec'] ?></p>
                                        <p><strong>Problèmes :</strong> <?= nl2br(htmlspecialchars($row['problemes_sec'])) ?></p>
                                        <p><strong>Temps recherche :</strong> <?= htmlspecialchars($row['temps_recherche']) ?></p>
                                        <p><strong>Perte trace :</strong> <?= $row['perte_trace'] ?></p>
                                        <p><strong>Complication passation :</strong> <?= nl2br(htmlspecialchars($row['complication_passation'])) ?></p>

                                        <h6>III. Trésorerie</h6>
                                        <p><strong>Cahier présent :</strong> <?= $row['a_cahier_tres'] ?></p>
                                        <p><strong>Outil remplacement :</strong> <?= htmlspecialchars($row['outil_remplacement_tres'] ?: 'N/A') ?></p>
                                        <p><strong>Qui remplit :</strong> <?= $row['qui_remplit_tres'] ?></p>
                                        <p><strong>Infos consignées :</strong> <?= htmlspecialchars($row['infos_consignees']) ?></p>
                                        <p><strong>Fréquence MAJ :</strong> <?= $row['frequence_maj_tres'] ?></p>
                                        <p><strong>Vérification comptes :</strong> <?= $row['verification_aumonier'] ?></p>
                                        <p><strong>Consultation libre :</strong> <?= $row['consultation_libre'] ?></p>
                                        <p><strong>Difficultés :</strong> <?= nl2br(htmlspecialchars($row['difficultes_tres'])) ?></p>
                                        <p><strong>Avantages :</strong> <?= nl2br(htmlspecialchars($row['avantages_cahier'])) ?></p>
                                        <p><strong>Solde correspond :</strong> <?= htmlspecialchars($row['solde_correspond']) ?></p>
                                        <p><strong>Justification si absent :</strong> <?= nl2br(htmlspecialchars($row['justification_depenses'])) ?></p>
                                        <p><strong>Note Transparence :</strong> <?= $row['transparence_note'] ?>/5</p>

                                        <h6>IV. Analyse des Freins</h6>
                                        <p><strong>Trop complexe :</strong> <?= $row['trop_complexe'] ?></p>
                                        <p><strong>Meilleure planification :</strong> <?= $row['meilleure_planification'] ?></p>
                                        <p><strong>Manque formation frein :</strong> <?= $row['manque_formation_frein'] ?></p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Graphique 1 : Possession Cahier Secrétariat
new Chart(document.getElementById('chartSec'), {
    type: 'doughnut',
    data: {
        labels: ['Oui', 'Non'],
        datasets: [{
            data: [<?= $stat_sec['Oui'] ?? 0 ?>, <?= $stat_sec['Non'] ?? 0 ?>],
            backgroundColor: ['#2ecc71', '#e74c3c'],
            borderWidth: 0
        }]
    },
    options: { plugins: { legend: { position: 'bottom' } } }
});

// Graphique 2 : Note de Transparence
new Chart(document.getElementById('chartTransp'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_keys($stat_transp)) ?>,
        datasets: [{
            label: 'Note / 5',
            data: <?= json_encode(array_values($stat_transp)) ?>,
            backgroundColor: '#3498db',
            borderRadius: 5
        }]
    },
    options: { 
        scales: { y: { beginAtZero: true, max: 5 } },
        plugins: { legend: { display: false } }
    }
});

// Graphique 3 : Formation Reçue
new Chart(document.getElementById('chartFormation'), {
    type: 'pie',
    data: {
        labels: ['Formés', 'Non Formés'],
        datasets: [{
            data: [<?= $stat_formation['Oui'] ?? 0 ?>, <?= $stat_formation['Non'] ?? 0 ?>],
            backgroundColor: ['#f1c40f', '#95a5a6']
        }]
    },
    options: { plugins: { legend: { position: 'bottom' } } }
});
</script>

</body>
</html>