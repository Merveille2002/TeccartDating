<?php
session_start();
include_once __DIR__ . '/../includes/db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if (!empty($username) && !empty($password)) {
        $stmt = mysqli_prepare($conn, "SELECT * FROM userinscrit WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        if ($user && $password === $user['password']) {
            $_SESSION['id_inscrit'] = $user['id_inscrit'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['id_utilisateur'] = $user['id_utilisateur'];
            header("Location:profil.php");
            exit();
        } else {
            $error = "⚠️ Nom d'utilisateur ou mot de passe incorrect.";
        }
        mysqli_stmt_close($stmt);
    } else {
        $error = "⚠️ Veuillez remplir tous les champs.";
    }
}
?>
<?php
 include_once __DIR__ . '/../includes/header.php'; 
 ?>
<main class="d-flex justify-content-center align-items-center vh-100 bg-light"  
      style="background-image: url('../images/fond.jpg'); 
             background-size: cover; 
             background-position: center;
             background-repeat: no-repeat;">
    <div class="card p-4 shadow" style="max-width: 400px; width: 100%;">
        <div class="card-body" style="background: pink;">
            
            <h1 class="card-title text-center mb-4 fs-4">
                Vient tenter ta chance et rencontre l'amour de ta vie !!!
            </h1>
            <?php if (!empty($error)): ?>
                <p class="text-danger text-center"><?= $error ?></p>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Entrez votre username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Entrez votre mot de passe" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-danger">Se connecter</button>
                </div>
                <p class="mt-3 text-center">
                    Pas encore inscrit ? <a href="inscription.php" class="text-danger">Créez un compte</a>
                </p>
            </form>
        </div>
    </div>
</main>
<?php include("../includes/footer.php"); ?>