<?php require __DIR__ . '/../partials/header.php'; ?>

<!-- HERO -->
<section class="hero">
  <div class="hero-badge fade-up">🎮 Plateforme communautaire de critiques</div>
  <h1 class="fade-up d1">Découvrez les meilleurs<br><span>Jeux Vidéo</span></h1>
  <p class="fade-up d2">Lisez des critiques authentiques, partagez vos avis et notez vos jeux préférés avec la communauté.</p>
  <div class="hero-actions fade-up d3">
    <?php if (!Session::isLoggedIn()): ?>
      <a href="/register" class="btn btn-primary">🚀 Rejoindre la communauté</a>
      <a href="#critiques" class="btn btn-outline">Voir les critiques</a>
    <?php else: ?>
      <a href="/create" class="btn btn-primary">✍️ Publier une critique</a>
      <a href="#critiques" class="btn btn-outline">Explorer</a>
    <?php endif; ?>
  </div>
  <div class="hero-stats fade-up">
    <div>
      <div class="stat-num"><?= count($critiques) ?>+</div>
      <div class="stat-label">Critiques</div>
    </div>
    <div>
      <div class="stat-num"><?= count($categories) ?></div>
      <div class="stat-label">Catégories</div>
    </div>
    <div>
      <div class="stat-num">∞</div>
      <div class="stat-label">Jeux couverts</div>
    </div>
  </div>
</section>

<!-- CRITIQUES -->
<div class="section" id="critiques">

  <!-- FILTER BAR avec recherche live -->
  <form method="GET" action="/" class="filter-bar">
    <div class="search-wrapper">
      <input type="text" id="search-input" name="search" placeholder="🔍  Rechercher un jeu..." value="<?= htmlspecialchars($search) ?>" autocomplete="off">
      <div id="search-live"></div>
    </div>
    <select name="categorie" class="form-control" style="width:200px">
      <option value="0">Toutes les catégories</option>
      <?php foreach ($categories as $cat): ?>
        <option value="<?= $cat['id'] ?>" <?= $categorieId == $cat['id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($cat['nom']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primary" style="flex-shrink:0">Filtrer</button>
  </form>

  <div class="section-title">
    <?= count($critiques) ?> critique<?= count($critiques) > 1 ? 's' : '' ?> trouvée<?= count($critiques) > 1 ? 's' : '' ?>
  </div>

  <?php if (empty($critiques)): ?>
    <div class="empty-state">
      <div class="icon">🎮</div>
      <h3>Aucune critique trouvée</h3>
      <p>Sois le premier à publier une critique !</p>
      <?php if (Session::hasRole(1)): ?>
        <a href="/create" class="btn btn-primary" style="margin-top:16px">✍️ Publier</a>
      <?php endif; ?>
    </div>
  <?php else: ?>
  <div class="cards-grid">
    <?php foreach ($critiques as $i => $c):
      $note = (int)$c['note'];
      $noteClass = $note >= 15 ? 'note-high' : ($note >= 10 ? 'note-mid' : 'note-low');
      $delay = $i < 3 ? ' d' . ($i+1) : '';
    ?>
    <div class="critique-card fade-up<?= $delay ?><?= $c['epingle'] ? ' pinned' : '' ?>">
      <?php if ($c['epingle']): ?>
        <div class="pinned-badge">⭐ À la une</div>
      <?php endif; ?>

      <?php if (!empty($c['image'])): ?>
        <img src="/public/img/games/<?= htmlspecialchars($c['image']) ?>" alt="<?= htmlspecialchars($c['titre']) ?>" class="card-img">
      <?php else: ?>
        <div class="card-img-placeholder">🎮</div>
      <?php endif; ?>

      <div class="card-body">
        <div class="card-title"><?= htmlspecialchars($c['titre']) ?></div>
        <div class="card-excerpt"><?= htmlspecialchars(mb_substr($c['contenu'], 0, 100)) ?>...</div>
        <span class="note-badge <?= $noteClass ?>">⭐ <?= $note ?>/20</span>
      </div>

      <div class="card-footer">
        <div class="card-author">Par <strong><?= htmlspecialchars($c['pseudo']) ?></strong><br>
          <span style="font-size:11px"><?= $c['date_creation'] ?></span>
        </div>
        <div class="card-actions">
          <button class="like-btn<?= (!empty($c['user_liked']) ? ' liked' : '') ?>" data-id="<?= $c['id'] ?>">
            ❤️ <span class="like-count"><?= $c['nb_likes'] ?></span>
          </button>
          <a href="/critique?id=<?= $c['id'] ?>" class="read-link">Lire →</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<script>
// Données pour recherche live
const allCritiques = <?= json_encode(array_map(fn($c) => [
  'id' => $c['id'],
  'titre' => $c['titre'],
  'note' => $c['note'],
  'pseudo' => $c['pseudo']
], $critiques)) ?>;

const input = document.getElementById('search-input');
const liveBox = document.getElementById('search-live');

input.addEventListener('input', function() {
  const q = this.value.trim().toLowerCase();
  if (q.length < 2) { liveBox.style.display = 'none'; return; }
  const results = allCritiques.filter(c => c.titre.toLowerCase().includes(q)).slice(0, 6);
  if (!results.length) { liveBox.style.display = 'none'; return; }
  liveBox.innerHTML = results.map(c => `
    <a href="/critique?id=${c.id}">
      🎮 ${c.titre}
      <span class="live-note">⭐ ${c.note}/20</span>
    </a>`).join('');
  liveBox.style.display = 'block';
});

document.addEventListener('click', e => {
  if (!input.contains(e.target)) liveBox.style.display = 'none';
});
</script>

<?php require __DIR__ . '/../partials/footer.php'; ?>
