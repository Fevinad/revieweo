<?php require __DIR__ . '/../partials/header.php'; ?>
<div class="form-page">
  <div class="form-card fade-up">
    <h2>Connexion 🎮</h2>
    <p class="form-subtitle">Content de te revoir !</p>
    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="/login">
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" placeholder="ton@email.com" required autofocus>
      </div>
      <div class="form-group">
        <label class="form-label">Mot de passe</label>
        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:6px">Se connecter →</button>
    </form>
    <p class="form-link">Pas encore de compte ? <a href="/register">S'inscrire</a></p>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
