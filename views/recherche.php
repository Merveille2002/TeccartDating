<?php
include_once __DIR__ . '/../includes/db.php';
session_start();

$min_age = $_GET['min_age'] ?? '';
$max_age = $_GET['max_age'] ?? '';
$langage = $_GET['langage'] ?? '';
$users = [];
$show_results = false;

$langages = [];
$stmt_langages = mysqli_prepare($conn, "SELECT id_langage, nom_langage FROM langage_de_programmation ORDER BY nom_langage");
mysqli_stmt_execute($stmt_langages);
$result_langages = mysqli_stmt_get_result($stmt_langages);
while ($row = mysqli_fetch_assoc($result_langages)) {
    $langages[] = $row;
}
mysqli_stmt_close($stmt_langages);

if ((!empty($min_age) || !empty($max_age)) || !empty($langage)) {
    $show_results = true;

    $sql = "
        SELECT utilisateurs.nom, utilisateurs.prenom, utilisateurs.age, utilisateurs.photo, userinscrit.username, langage_de_programmation.nom_langage
        FROM utilisateurs 
        LEFT JOIN userinscrit  ON utilisateurs.id_utilisateur = userinscrit.id_utilisateur
        LEFT JOIN langage_de_programmation  ON userinscrit.id_langage = langage_de_programmation.id_langage
        WHERE 1=1
    ";

    $types = "";
    $params = [];

    if (is_numeric($min_age) && $min_age >= 0) {
        $sql .= " AND utilisateurs.age >= ? ";
        $types .= "i";
        $params[] = $min_age;
    }

    if (is_numeric($max_age) && $max_age >= 0) {
        $sql .= " AND utilisateurs.age <= ? ";
        $types .= "i";
        $params[] = $max_age;
    }

    if (!empty($langage)) {
        $sql .= " AND langage_de_programmation.id_langage = ? ";
        $types .= "i";
        $params[] = $langage;
    }

    $sql .= " LIMIT 50";

    $stmt = mysqli_prepare($conn, $sql);

    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
    mysqli_stmt_close($stmt);
}
?>

<?php include_once __DIR__ . '/../includes/header.php'; ?>

<main class="container mt-5" style="max-width:700px;">
    <h2 class="text-center mb-4 text-danger">💘 Recherche de l'Amour 💘</h2>

    <form method="get" class="mb-4 p-4 border rounded shadow-sm bg-light">
        <div class="row mb-3">
            <label class="form-label fw-bold">Tranche d'âge</label>
            <div class="col-md-6">
                <input type="number" name="min_age" class="form-control" 
                       placeholder="Âge minimum" min="18"
                       value="<?= htmlspecialchars($min_age) ?>">
            </div>
            <div class="col-md-6">
                <input type="number" name="max_age" class="form-control" 
                       placeholder="Âge maximum" min="18"
                       value="<?= htmlspecialchars($max_age) ?>">
            </div>
        </div>

        <div class="mb-3">
            <label for="langage" class="form-label fw-bold">Langage préféré</label>
            <select name="langage" id="langage" class="form-select">
                <option value="">-- Peu importe --</option>
                <?php foreach ($langages as $l): ?>
                    <option value="<?= htmlspecialchars($l['id_langage']) ?>"
                            <?= $langage == $l['id_langage'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($l['nom_langage']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="text-center">
            <button type="submit" class="btn pink-btn btn-lg w-75 mt-3">Trouver mon Âme Sœur</button>
        </div>
    </form>

    <?php if ($show_results): ?>
        <hr>
        <h4 class="text-primary mb-3">Résultats :</h4>
        
        <?php if (!empty($users)): ?>
            <?php foreach ($users as $user): ?>
                <div class="card mb-3 p-3 border-danger shadow-sm">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <?php if (!empty($user['photo'])): ?>
                                <img src="../uploads/<?= htmlspecialchars($user['photo']) ?>" 
                                     alt="Photo de profil" 
                                     style="width:80px; height:80px; object-fit:cover; border-radius:50%; border: 2px solid #dc3545;">
                            <?php else: ?>
                                <div style="width:80px; height:80px; border-radius:50%; background-color:#f8d7da; line-height:80px; text-align:center; font-size:2rem;">?</div>
                            <?php endif; ?>
                        </div>
                        <div class="col">
                            <h5 class="card-title mb-1 text-danger">
                                <?= htmlspecialchars($user['prenom']) ?> (<?= htmlspecialchars($user['age']) ?> ans)
                            </h5>
                            <p class="card-text mb-0">
                                <small class="text-muted">Username:</small> @<?= htmlspecialchars($user['username']) ?>
                            </p>
                            <p class="card-text">
                                <small class="text-muted">Code en:</small> 
                                <span class="badge bg-secondary"><?= htmlspecialchars($user['nom_langage'] ?? 'Non spécifié') ?></span>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-danger">😭 Aucun profil trouvé avec ces critères.</p>
        <?php endif; ?>
    <?php endif; ?>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
