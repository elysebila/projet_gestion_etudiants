<?php
$user = $_POST['user'] ?? 'Administrateur';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Tableau de bord</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="container mt-5">
        <h2 class="page-title">Tableau de bord</h2>

        <div class="alert alert-success">
            Bienvenue,
            <?= htmlspecialchars($user) ?>.
        </div>

        <div class="row">
            <div class="col-md-6">
                <a href="ajouter.php" class="btn btn-primary w-100 p-3">
                    Ajouter un étudiant
                </a>
            </div>

            <div class="col-md-6">
                <a href="liste.php" class="btn btn-secondary w-100 p-3">
                    Voir la liste des étudiants
                </a>
            </div>
        </div>

        <a href="../index.php" class="btn btn-light mt-4">
            Déconnexion
        </a>
    </div>

</body>

</html>