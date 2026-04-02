<?php
$page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">  
    <title>TECCART DATING</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
    <style>
        body {
             margin:0;
              font-family: Arial, sans-serif;
              background-image: url('../images/fond.jpg'); 
              background-size: cover; 
              background-position: center;
              background-repeat: no-repeat;
             }
             h1{
                font-family:Lato;
                font-weight: bold;
             }

        .top-banner {
             background:#D00070; 
             color:white; 
             font-style:italic;
             font-weight:bold;
             padding:5px 0; 
             overflow:hidden; 
             white-space:nowrap; 
            }
        .top-banner span { 
            display:inline-block; 
            padding-left:100%; 
            animation:defilement 15s linear infinite; 
        }
        @keyframes defilement { 
            from {
                transform:translateX(0);
            } 
            to {
                transform:translateX(-100%);
            } 
        }
        header { 
            display:flex; 
            align-items:center; 
            justify-content:space-between; 
            background:pink; 
            padding:10px 20px; 
            
            border-bottom:2px solid #ddd; 
        }
        .logo-container { 
            display:flex; 
            align-items:center; 
        }
        .logo-container img {
             height:40px; 
             margin-right:10px;
        }
        .logo-container h1 { 
            font-size:20px;
            margin:0; color:#333; 
        }
        .auth-buttons a, .auth-buttons form button {
            text-decoration:none; 
            padding:8px 15px; 
            margin-left:10px;
            border-radius:5px; 
            border:1px solid #ff0099ff;
            color:red; 
            font-style:italic;
            font-weight:bold;
            background:#fff; 
            transition:all 0.3s ease;
            cursor:pointer;
        }
        .auth-buttons a:hover, .auth-buttons form button:hover {
            background:red; 
            color:white;
        }

        .pink-btn{
            background:#ff0099ff;
            color:white;
        }
    </style>
</head>
<body>
<div class="top-banner">
    <span> 💖 Bienvenue sur le site de l'amour 💖 | 3030 RUE HOCHELAGA | 438-123-456</span>
</div>
<header>
    <div class="logo-container">
        <img src="../images/logo.png" alt="Logo">
        <h1>TECCART DATING</h1>
    </div>
    <div class="auth-buttons">
        <?php if (!isset($_SESSION['username'])): ?>
            <a href="inscription.php">Inscription</a>
            <a href="connexion.php">Connexion</a>
        <?php else: ?>
            <span>Bienvenue, <?= htmlspecialchars($_SESSION['username']) ?></span>
            <form method="post" action="logout.php" style="display:inline;">
                <button type="submit" name="logout">Déconnexion</button>
            </form>
        <?php endif; ?>
    </div>
    </header>