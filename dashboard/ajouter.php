<?php
require_once("../config/database.php");

$message = "";

if (isset($_POST['enregistrer'])) {
    $matricule = $_POST['matricule'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $promotion = $_POST['promotion'];

    $check = $pdo->prepare("SELECT id FROM etudiants WHERE matricule = ?");
    $check->execute([$matricule]);

    if ($check->rowCount() > 0) {
        $message = "<div class='alert alert-danger'>Ce matricule existe déjà.</div>";
    } else {
        $sql = "INSERT INTO etudiants (matricule, nom, prenom, promotion)
                VALUES (:matricule, :nom, :prenom, :promotion)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':matricule' => $matricule,
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':promotion' => $promotion
        ]);

        $message = "<div class='alert alert-success'>Étudiant enregistré avec succès.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ajouter un étudiant</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="container mt-5">
        <div class="card shadow mx-auto" style="max-width: 500px;">
            <div class="card-body p-4">
                <h3 class="text-center mb-4">Nouvel Étudiant</h3>

                <?= $message ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Matricule</label>
                        <input type="text" name="matricule" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nom</label>
                        <input type="text" name="nom" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Prénom</label>
                        <input type="text" name="prenom" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Promotion</label>
                        <select name="promotion" class="form-select" required>
                            <option value="">-- Choisir une promotion --</option>
                            <option value="L1 Informatique">L1 Informatique</option>
                            <option value="L2 Informatique">L2 Informatique</option>
                            <option value="L3 Informatique">L3 Informatique</option>
                            <option value="L1 Économie">L1 Économie</option>
                            <option value="L2 Économie">L2 Économie</option>
                            <option value="L3 Économie">L3 Économie</option>
                        </select>
                    </div>

                    <button type="submit" name="enregistrer" class="btn btn-primary w-100">
                        Enregistrer
                    </button>

                    <a href="index.php" class="btn btn-light w-100 mt-3">
                        Retour au tableau de bord
                    </a>
                </form>
            </div>
        </div>
    </div>

</body>

</html>