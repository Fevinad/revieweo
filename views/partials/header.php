<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Revieweo 🎮</title>
  <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>
<nav class="navbar">
  <div class="navbar-inner">
    <a class="navbar-brand" href="/">🎮 REVIEWEO</a>
    <?php if (Session::isLoggedIn()): ?>
      <?php if (Session::hasRole(1)): ?>
        <a class="nav-link" href="/dashboard">Mon espace</a>
        <a class="nav-link" href="/create">+ Publier</a>
      <?php endif; ?>
      <?php if (Session::hasRole(2)): ?>
        <a class="btn-nav warn" href="/admin">⚙ Admin</a>
      <?php endif; ?>
      <a class="nav-link" href="/profile">👤 <?= htmlspecialchars(Session::get('pseudo')) ?></a>
      <a class="nav-link" href="/logout">Déconnexion</a>
    <?php else: ?>
      <a class="nav-link" href="/login">Connexion</a>
      <a class="btn-nav" href="/register">Inscription</a>
    <?php endif; ?>
  </div>
</nav>
