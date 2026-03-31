<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merci - MADEB Enquête</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .success-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
        }
        .icon-box {
            width: 80px;
            height: 80px;
            background: #d1e7dd;
            color: #198754;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin: 0 auto 20px;
        }
        .btn-madeb {
            background-color: #0d6efd;
            color: white;
            border-radius: 10px;
            padding: 10px 25px;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-madeb:hover {
            background-color: #0042a5;
            color: white;
        }
    </style>
</head>
<body>

<div class="success-card">
    <div class="icon-box">
        <i class="bi bi-check-lg"></i>
    </div>
    <h2 class="text-dark mb-3">Merci pour votre participation !</h2>
    <p class="text-muted">
        Vos réponses ont été enregistrées avec succès. Elles contribueront précieusement à l'analyse de la gestion administrative et financière au sein du <strong>MADEB</strong>.
    </p>
    <hr class="my-4">
    <p class="small text-muted mb-4">
        Votre contribution nous aide à améliorer l'accompagnement des encadreurs dans nos paroisses.
    </p>
    <a href="index.php" class="btn btn-madeb">
        <i class="bi bi-arrow-left"></i> Retour au formulaire
    </a>
</div>

</body>
</html>