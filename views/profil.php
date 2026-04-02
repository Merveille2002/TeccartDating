<?php
include_once __DIR__ . '/../includes/db.php';
session_start();

$username = $_SESSION['username'] ?? null;
if (!$username) {
    header("Location: connexion.php");
    exit();
}
$stmt = mysqli_prepare($conn, "
    SELECT utilisateurs.id_utilisateur, utilisateurs.nom, utilisateurs.prenom, utilisateurs.age, utilisateurs.photo,
           langage_de_programmation.nom_langage, userinscrit.id_inscrit, userinscrit.id_langage
    FROM utilisateurs
    LEFT JOIN userinscrit  ON utilisateurs.id_utilisateur = userinscrit.id_utilisateur
    LEFT JOIN langage_de_programmation  ON userinscrit.id_langage = langage_de_programmation.id_langage
    WHERE userinscrit.username = ?
");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    session_unset();
    session_destroy();
    header("Location: connexion.php");
    exit();
}

$id_utilisateur = (int)($user['id_utilisateur'] ?? 0);
$id_inscrit     = (int)($user['id_inscrit'] ?? 0);
$nom            = $user['nom'] ?? '';
$prenom         = $user['prenom'] ?? '';
$age            = $user['age'] ?? '';
$langage        = $user['nom_langage'] ?? '';
$current_lang_id= (int)($user['id_langage'] ?? 0);
$photo          = $user['photo'] ?? '';

if (isset($_POST['delete'])) {
    if ($id_inscrit) {
        $del1 = mysqli_prepare($conn, "DELETE FROM userinscrit WHERE id_inscrit = ?");
        mysqli_stmt_bind_param($del1, "i", $id_inscrit);
        mysqli_stmt_execute($del1);
        mysqli_stmt_close($del1);
    }

    if ($id_utilisateur) {
        if (!empty($photo) && file_exists(__DIR__ . "/../uploads/" . $photo)) {
            @unlink(__DIR__ . "/../uploads/" . $photo);
        }

        $del2 = mysqli_prepare($conn, "DELETE FROM utilisateurs WHERE id_utilisateur = ?");
        mysqli_stmt_bind_param($del2, "i", $id_utilisateur);
        mysqli_stmt_execute($del2);
        mysqli_stmt_close($del2);
    }

    session_unset();
    session_destroy();
    header("Location: inscription.php");
    exit();
}

$langages = [];
$resLang = mysqli_query($conn, "SELECT id_langage, nom_langage FROM langage_de_programmation ORDER BY nom_langage");
if ($resLang) {
    while ($r = mysqli_fetch_assoc($resLang)) {
        $langages[] = $r;
    }
    mysqli_free_result($resLang);
}
if (isset($_POST['update'])) {
    $new_nom      = trim($_POST['nom'] ?? $nom);
    $new_prenom   = trim($_POST['prenom'] ?? $prenom);
    $new_age      = intval($_POST['age'] ?? $age);
    $new_username = trim($_POST['username'] ?? $username);
    $new_password = trim($_POST['password'] ?? ''); 
    $new_lang_id  = intval($_POST['id_langage'] ?? $current_lang_id);

    $error = "";
    if ($new_nom === '' || $new_prenom === '' || $new_age <= 0 || $new_username === '') {
        $error = "Veuillez remplir les champs obligatoires (nom, prénom, âge, username).";
    }
    if ($error === '') {
        $check = mysqli_prepare($conn, "SELECT id_inscrit FROM userinscrit WHERE username = ? AND id_inscrit != ?");
        mysqli_stmt_bind_param($check, "si", $new_username, $id_inscrit);
        mysqli_stmt_execute($check);
        $res_check = mysqli_stmt_get_result($check);
        if ($row_check = mysqli_fetch_assoc($res_check)) {
            $error = "Ce nom d'utilisateur est déjà utilisé par un autre compte.";
        }
        mysqli_stmt_close($check);
    }
    if ($error === '') {
        $upd_u = mysqli_prepare($conn, "UPDATE utilisateurs SET nom = ?, prenom = ?, age = ? WHERE id_utilisateur = ?");
        mysqli_stmt_bind_param($upd_u, "ssii", $new_nom, $new_prenom, $new_age, $id_utilisateur);
        mysqli_stmt_execute($upd_u);
        mysqli_stmt_close($upd_u);

        if ($new_password !== '') {
            $upd_ui = mysqli_prepare($conn, "UPDATE userinscrit SET username = ?, password = ?, id_langage = ? WHERE id_inscrit = ?");
            mysqli_stmt_bind_param($upd_ui, "ssii", $new_username, $new_password, $new_lang_id, $id_inscrit);
        } else {
            $upd_ui = mysqli_prepare($conn, "UPDATE userinscrit SET username = ?, id_langage = ? WHERE id_inscrit = ?");
            mysqli_stmt_bind_param($upd_ui, "sii", $new_username, $new_lang_id, $id_inscrit);
        }
        mysqli_stmt_execute($upd_ui);
        mysqli_stmt_close($upd_ui);

        $_SESSION['username'] = $new_username;
        $_SESSION['nom'] = $new_nom;
        $_SESSION['prenom'] = $new_prenom;
        $_SESSION['age'] = $new_age;

        header("Location: profil.php");
        exit();
    }
}

?>

<?php include_once __DIR__ . '/../includes/header.php'; ?>

<main class="container mt-5" style="max-width:600px;">
    <h2 class="text-center mb-4">Profil de <?= htmlspecialchars($username) ?></h2>

    <div class="card p-4 bg-light">
        <?php if (!empty($photo)): ?>
            <div class="text-center mb-3">
                <img src="../uploads/<?= htmlspecialchars($photo) ?>" alt="Photo de profil" style="max-width:200px; border-radius:10px;">
            </div>
        <?php endif; ?>

        <p><strong>Nom :</strong> <?= htmlspecialchars($nom) ?></p>
        <p><strong>Prénom :</strong> <?= htmlspecialchars($prenom) ?></p>
        <p><strong>Âge :</strong> <?= htmlspecialchars($age) ?> ans</p>
        <p><strong>Nom d'utilisateur :</strong> <?= htmlspecialchars($username) ?></p>
        <p><strong>Langage préféré :</strong> <?= htmlspecialchars($langage) ?></p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger mt-3"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="d-flex justify-content-between mt-4">
            
            <button type="button" class="btn pink-btn" onclick="document.getElementById('formUpdate').style.display = (document.getElementById('formUpdate').style.display === 'none') ? 'block' : 'none'">
                Modifier profil
            </button>

           
            <form method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer votre profil ?');">
                <button type="submit" name="delete" class="btn btn-danger">Supprimer profil</button>
            </form>

            <a href="recherche.php" class="btn pink-btn">Rechercher</a>
        </div>

        <div id="formUpdate" class="mt-4" style="display:none;">
            <h4>Modifier mon profil</h4>
            <form method="POST">
                <div class="mb-3">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" name="nom" id="nom" class="form-control" value="<?= htmlspecialchars($nom) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input type="text" name="prenom" id="prenom" class="form-control" value="<?= htmlspecialchars($prenom) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="age" class="form-label">Âge</label>
                    <input type="number" name="age" id="age" class="form-control" value="<?= htmlspecialchars($age) ?>" required>
                </div>

                <hr>

                <div class="mb-3">
                    <label for="username" class="form-label">Nom d'utilisateur</label>
                    <input type="text" name="username" id="username" class="form-control" value="<?= htmlspecialchars($username) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Nouveau mot de passe <small class="text-muted">(laisser vide = ne pas changer)</small></label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Nouveau mot de passe">
                </div>

                <div class="mb-3">
                    <label for="id_langage" class="form-label">Langage préféré</label>
                    <select name="id_langage" id="id_langage" class="form-select" required>
                        <option value="">-- Sélectionnez --</option>
                        <?php foreach ($langages as $l): ?>
                            <option value="<?= (int)$l['id_langage'] ?>" <?= ((int)$l['id_langage'] === $current_lang_id) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($l['nom_langage']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" name="update" class="btn btn-danger">Enregistrer</button>
            </form>
        </div>
    </div>
    
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
