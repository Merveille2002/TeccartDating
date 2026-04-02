<?php
include_once __DIR__ . '/../includes/db.php';


$langages = [];
$sql = "SELECT id_langage, nom_langage FROM langage_de_programmation";
$res = mysqli_query($conn, $sql);
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        $langages[] = $row;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $age = intval($_POST['age']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $id_langage = intval($_POST['langage']);
    $photo = null;

    if (!empty($_FILES['photo']['name'])) {
        $target_dir = __DIR__ . "/../uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $photo_name = time() . "_" . basename($_FILES["photo"]["name"]);
        $target_file = $target_dir . $photo_name;

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
            $photo = $photo_name;
        }
    }
    $stmt = mysqli_prepare($conn, "INSERT INTO utilisateurs (nom, prenom, age, photo) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssis", $nom, $prenom, $age, $photo);
    mysqli_stmt_execute($stmt);
    $id_utilisateur = mysqli_insert_id($conn);
    $stmt2 = mysqli_prepare($conn, "INSERT INTO userinscrit (username, password, id_utilisateur, id_langage) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt2, "ssii", $username, $password, $id_utilisateur, $id_langage);
    mysqli_stmt_execute($stmt2);

    
    header("Location: connexion.php");
    exit();
}
?>

<?php include_once __DIR__ . '/../includes/header.php'; ?>

<main class="container mt-5"  style="max-width:600px; background-image: url('../images/fond.jpg');  background-size: cover; 
             background-position: center;
             background-repeat: non-repeat;">
             
    <h2 class="text-center mb-4">Inscription</h2>
    <form method="post" enctype="multipart/form-data" class="border p-4 rounded bg-light">
        <div class="mb-3">
            <label type="nom" class="form-label">Nom</label>
            <input type="text" name="nom" id="nom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label type="prenom" class="form-label">Prénom</label>
            <input type="text" name="prenom" id="prenom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label type="age" class="form-label">Âge</label>
            <input type="number" name="age" id="age" class="form-control" required>
        </div>
        <div class="mb-3">
            <label type="photo" class="form-label">Photo</label>
            <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
        </div>
        <div class="mb-3">
            <label type="langage" class="form-label">Langage de programmation favori</label>
            <select name="langage" id="langage" class="form-select" required>
                <option value="">-- Sélectionnez --</option>
                <?php foreach ($langages as $langage): ?>
                    <option value="<?= $langage['id_langage'] ?>"><?= htmlspecialchars($langage['nom_langage']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label type="username" class="form-label">Nom d'utilisateur</label>
            <input type="text" name="username" id="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label type="password" class="form-label">Mot de passe</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 btn btn-danger">S'inscrire</button>
    </form>
</main>


<?php include_once __DIR__ . '/../includes/footer.php'; ?>
