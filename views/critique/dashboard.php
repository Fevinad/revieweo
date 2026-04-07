<?php require __DIR__ . '/../partials/header.php'; ?>
<div class="page-wrap">

  <!-- Profil banner -->
  <div class="profile-banner fade-up">
    <div class="profile-avatar"><?= strtoupper(substr(Session::get('pseudo'), 0, 1)) ?></div>
    <div>
      <div class="profile-info">
        <h2><?= htmlspecialchars(Session::get('pseudo')) ?></h2>
        <p>🎮 Critique Revieweo</p>
      </div>
      <div class="profile-stats">
        <div>
          <div class="p-stat-num"><?= count($critiques) ?></div>
          <div class="p-stat-label">Critiques</div>
        </div>
        <div>
          <div class="p-stat-num"><?= array_sum(array_column($critiques, 'nb_likes')) ?></div>
          <div class="p-stat-label">Likes reçus</div>
        </div>
        <?php if (count($critiques) > 0): ?>
        <div>
          <div class="p-stat-num"><?= round(array_sum(array_column($critiques, 'note')) / count($critiques), 1) ?></div>
          <div class="p-stat-label">Note moy.</div>
        </div>
        <?php endif; ?>
      </div>
    </div>
    <a href="/create" class="btn btn-primary" style="margin-left:auto">✍️ Nouvelle critique</a>
  </div>

  <div class="section-title">Mes critiques</div>

  <?php if (empty($critiques)): ?>
    <div class="empty-state">
      <div class="icon">🎮</div>
      <h3>Aucune critique publiée</h3>
      <p>Lance-toi et partage ton premier avis !</p>
      <a href="/create" class="btn btn-primary" style="margin-top:16px">✍️ Publier</a>
    </div>
  <?php else: ?>
  <div class="table-card">
    <table>
      <thead>
        <tr>
          <th>Titre</th>
          <th>Note</th>
          <th>Date</th>
          <th>Likes</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($critiques as $c):
          $note = (int)$c['note'];
          $cls = $note >= 15 ? 'note-high' : ($note >= 10 ? 'note-mid' : 'note-low');
        ?>
        <tr>
          <td style="font-weight:600"><?= htmlspecialchars($c['titre']) ?></td>
          <td><span class="note-badge <?= $cls ?>">⭐ <?= $note ?>/20</span></td>
          <td style="color:var(--grey)"><?= $c['date_creation'] ?></td>
          <td style="color:var(--red)">❤️ <?= $c['nb_likes'] ?></td>
          <td>
            <div style="display:flex;gap:6px">
              <a href="/edit?id=<?= $c['id'] ?>" class="btn btn-sm btn-warn-soft">✏️ Modifier</a>
              <a href="/delete?id=<?= $c['id'] ?>" class="btn btn-sm btn-danger-soft" onclick="return confirm('Supprimer cette critique ?')">🗑 Supprimer</a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
