<?php require __DIR__ . '/../partials/header.php'; ?>
<div class="form-page">
  <div class="form-card fade-up">
    <h2>Inscription 🚀</h2>
    <p class="form-subtitle">Rejoins la communauté Revieweo</p>
    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="/register">
      <div class="form-group">
        <label class="form-label">Pseudo</label>
        <input type="text" name="pseudo" class="form-control" placeholder="GamerPro42" required autofocus>
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" placeholder="ton@email.com" required>
      </div>
      <div class="form-group">
        <label class="form-label">Mot de passe</label>
        <input type="password" name="password" class="form-control" placeholder="8 caractères min." required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:6px">Créer mon compte →</button>
    </form>
    <p class="form-link">Déjà un compte ? <a href="/login">Se connecter</a></p>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
