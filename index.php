<?php
$pdo = new PDO("mysql:host=localhost;dbname=madeb_enquete;charset=utf8", "root", "");
$paroisses = $pdo->query("SELECT * FROM paroisses ORDER BY nom")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enquête MADEB - Mémoire JA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f4f7f6; padding: 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .survey-card { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); max-width: 900px; margin: auto; position: relative; }
        .section-title { border-left: 5px solid #2575fc; padding-left: 15px; margin: 35px 0 20px 0; color: #2575fc; font-weight: bold; }
        .question-label { font-weight: 500; margin-top: 15px; display: block; }
        .intro-text { background: #eef4ff; padding: 20px; border-radius: 10px; border-left: 5px solid #6a11cb; }
        
        .admin-login-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }
        @media (max-width: 768px) {
            .admin-login-btn { position: static; text-align: center; margin-bottom: 20px; }
        }
    </style>
</head>
<body>

<div class="admin-login-btn">
    <a href="admin_results.php" class="btn btn-outline-secondary btn-sm shadow-sm">
        <i class="bi bi-person-lock"></i> Espace Admin
    </a>
</div>

<div class="container">
    <div class="survey-card">
        <div class="text-center mb-4">
            <h2 style="color: #6a11cb;">FORMULAIRE D'ENQUETE - CORED LAGOYE</h2>
            <div class="intro-text text-start mt-4">
                <strong>Objet :</strong> Enquête sur la gestion administrative paroissiale<br><br>
                Chers encadreurs, dans le cadre de la rédaction de mon <strong>mémoire pour l'obtention du titre de Jeune Accompagnateur (JA)</strong>, 
                je sollicite votre précieuse collaboration. Vos réponses permettront d'analyser l'utilisation des cahiers de secrétariat 
                et de trésorerie afin d'améliorer la gestion de notre mouvement. 
                <br>
                <br><strong>Merci pour votre temps.</strong>
            </div>
        </div>

        <form action="save_survey.php" method="POST">
            
            <h4 class="section-title">I. Informations Générales</h4>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="question-label">1. Nom du répondant :</label>
                    <input type="text" name="repondant" class="form-control" placeholder="Nom et Prénoms" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="question-label">2. Votre Paroisse :</label>
                    <select name="paroisse_id" class="form-select" required>
                        <option value="">-- Choisir une paroisse --</option>
                        <?php foreach($paroisses as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= $p['nom'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="question-label">3. Titre et poste dans le bureau :</label>
                    <input type="text" name="poste" class="form-control" placeholder="Ex: Secrétaire Paroissial" required>
                </div>
            </div>

            <h4 class="section-title">II. Questionnaire 1 : Cahier de Secrétariat</h4>
            
            <label class="question-label">4. Avez-vous un cahier de secrétariat ?</label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="a_cahier_sec" value="Oui" required> <label>Oui</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="a_cahier_sec" value="Non"> <label>Non</label>
            </div>

            <label class="question-label">5. Si non, quel outil utilisez-vous à la place ?</label>
            <input type="text" name="outil_remplacement_sec" class="form-control" placeholder="Feuilles volantes, mémoire, outil informatique, rien">

            <label class="question-label">6. Depuis quelle année ce cahier est-il utilisé ?</label>
            <select name="anciennete_sec" class="form-select">
                <option value="Moins d’un an">Moins d’un an</option>
                <option value="1-2 ans">1-2 ans</option>
                <option value="3 ans et plus">3 ans et plus</option>
            </select>

            <label class="question-label">7. Que notez-vous régulièrement dans ce cahier ? (Plusieurs choix possibles)</label>
            <div class="row">
                <div class="col-md-6"><input type="checkbox" name="elements_notes_sec[]" value="Réunions"> Comptes rendus de réunions</div>
                <div class="col-md-6"><input type="checkbox" name="elements_notes_sec[]" value="Activités"> Activités réalisées</div>
                <div class="col-md-6"><input type="checkbox" name="elements_notes_sec[]" value="Correspondances"> Correspondances</div>
                <div class="col-md-6"><input type="checkbox" name="elements_notes_sec[]" value="Membres"> Noms des membres</div>
                <div class="col-md-6"><input type="checkbox" name="elements_notes_sec[]" value="Rien"> Rien de spécifique</div>
            </div>

            <label class="question-label">8. À quelle fréquence est-il mis à jour ?</label>
            <select name="frequence_maj_sec" class="form-select">
                <option value="Après chaque réunion">Après chaque réunion</option>
                <option value="Chaque mois">Chaque mois</option>
                <option value="Rarement">Rarement</option>
                <option value="Jamais">Jamais</option>
            </select>

            <label class="question-label">9. Le cahier est-il bien conservé et accessible à la relève ?</label>
            <select name="bien_conserve_sec" class="form-select">
                <option value="Oui">Oui</option>
                <option value="Non">Non</option>
                <option value="Je ne sais pas">Je ne sais pas</option>
            </select>

            <label class="question-label">10. Avez-vous reçu une formation sur la tenue du cahier ?</label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="formation_sec" value="Oui"> <label>Oui</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="formation_sec" value="Non"> <label>Non</label>
            </div>

            <label class="question-label">11. Quels sont les problèmes rencontrés dans la gestion de ce cahier ?</label>
            <textarea name="problemes_sec" class="form-control" rows="2"></textarea>

            <label class="question-label">12. Combien de temps vous faut-il pour retrouver un document datant de plus de 6 mois ?</label>
            <input type="text" name="temps_recherche" class="form-control">

            <label class="question-label">13. Avez-vous déjà perdu la trace d’un courrier important ou d’une demande de sacrement ?</label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="perte_trace" value="Oui"> <label>Oui</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="perte_trace" value="Non"> <label>Non</label>
            </div>

            <label class="question-label">14. L’absence de cahier complique-t-elle la passation de charge ?</label>
            <textarea name="complication_passation" class="form-control" rows="2"></textarea>


            <h4 class="section-title">III. Questionnaire 2 : Cahier de Trésorerie</h4>

            <label class="question-label">15. Disposez-vous d’un cahier de trésorerie ?</label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="a_cahier_tres" value="Oui" required> <label>Oui</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="a_cahier_tres" value="Non"> <label>Non</label>
            </div>

            <label class="question-label">16. Si non, quel outil utilisez-vous à la place ?</label>
            <input type="text" name="outil_remplacement_tres" class="form-control" placeholder="Feuilles volantes, mémoire, outil informatique, rien">

            <label class="question-label">17. Qui est chargé de le remplir ?</label>
            <select name="qui_remplit_tres" class="form-select">
                <option value="Le trésorier">Le trésorier</option>
                <option value="Le responsable">Le responsable</option>
                <option value="Un autre membre">Un autre membre</option>
                <option value="Personne">Personne</option>
            </select>

            <label class="question-label">18. Quelles informations y sont consignées ? (Plusieurs choix possibles)</label>
            <div class="row">
                <div class="col-md-6"><input type="checkbox" name="infos_tres[]" value="Recettes"> Recettes (cotisations, dons...)</div >
                <div class="col-md-6"><input type="checkbox" name="infos_tres[]" value="Dépenses"> Dépenses (achats, déplacements...)</div >
                <div class="col-md-6"><input type="checkbox" name="infos_tres[]" value="Soldes"> Soldes mensuels</div >
                <div class="col-md-6"><input type="checkbox" name="infos_tres[]" value="Justificatifs"> Pièces justificatives</div >
                <div class="col-md-12"><input type="text" name="autre_info_tres" class="form-control mt-1" placeholder="Autre à préciser"></div>
            </div>

            <label class="question-label">19. À quelle fréquence ce cahier est-il mis à jour ?</label>
            <select name="frequence_maj_tres" class="form-select">
                <option value="Chaque activité">Chaque activité</option>
                <option value="Chaque mois">Chaque mois</option>
                <option value="Rarement">Rarement</option>
                <option value="Jamais">Jamais</option>
            </select>

            <label class="question-label">20. Existe-t-il une vérification des comptes par un conseiller ou aumônier ?</label>
            <select name="verif_comptes" class="form-select">
                <option value="Oui">Oui</option><option value="Non">Non</option><option value="Parfois">Parfois</option>
            </select>

            <label class="question-label">21. Les membres du bureau peuvent-ils consulter ce cahier librement ?</label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="consultation_libre" value="Oui"> <label>Oui</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="consultation_libre" value="Non"> <label>Non</label>
            </div>

            <label class="question-label">22. Avez-vous rencontré des difficultés à tenir ce cahier ?</label>
            <textarea name="difficultes_tres" class="form-control" rows="2" placeholder="Si oui, lesquelles ?"></textarea>

            <label class="question-label">23. Selon vous, quels sont les avantages de ce cahier pour le MADEB ?</label>
            <textarea name="avantages_cahier" class="form-control" rows="2"></textarea>

            <label class="question-label">24. Le solde en caisse correspond-il toujours aux écritures ?</label>
            <input type="text" name="solde_correspond" class="form-control">

            <label class="question-label">25. Comment justifiez-vous les dépenses en l’absence de cahier formel ?</label>
            <textarea name="justification_depenses" class="form-control" rows="2"></textarea>

            <label class="question-label">26. Niveau de transparence : l'utilisation du cahier réduit-elle les risques ? (Échelle 1 à 5)</label>
            <input type="range" name="transparence_note" class="form-range" min="1" max="5">

            <h4 class="section-title">IV. Analyse des Freins et Avantages</h4>
            <div class="mb-3">
                <label class="question-label">Le cahier est trop complexe à remplir au quotidien ?</label>
                <select name="trop_complexe" class="form-select">
                    <option value="Oui">Oui</option><option value="Non">Non</option><option value="Un peu">Un peu</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="question-label">Le cahier permet une meilleure planification des projets ?</label>
                <select name="meilleure_planification" class="form-select">
                    <option value="Oui">Oui</option><option value="Non">Non</option><option value="Un peu">Un peu</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="question-label">Le manque de formation empêche l'utilisation correcte ?</label>
                <select name="manque_formation_frein" class="form-select">
                    <option value="Oui">Oui</option><option value="Non">Non</option><option value="Un peu">Un peu</option>
                </select>
            </div>

            <div class="text-center mt-5">
                <button type="submit" class="btn btn-primary btn-lg px-5 shadow">Soumettre l'enquête</button>
            </div>
        </form>

        <hr class="mt-5">
        <div class="text-center pb-3">
            <small class="text-muted">
                &copy; 2026 - MADEB Enquête Vicariat d'ATTAKE | 
                <a href="login.php" class="text-decoration-none">Administration</a>
            </small>
        </div>
    </div>
</div>

</body>
</html>