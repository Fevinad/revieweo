<?php require __DIR__ . '/../partials/header.php'; ?>
<div class="article-wrap">
  <a href="/" class="article-back">← Retour aux critiques</a>
  <div class="article-card">
    <?php if (!empty($critique['image'])): ?>
      <img src="/public/img/games/<?= htmlspecialchars($critique['image']) ?>" alt="" style="width:100%;height:220px;object-fit:cover;display:block">
    <?php endif; ?>
    <div class="article-header">
      <h1><?= htmlspecialchars($critique['titre']) ?></h1>
      <div class="article-meta">
        <?php
          $note = (int)$critique['note'];
          $cls = $note >= 15 ? 'note-high' : ($note >= 10 ? 'note-mid' : 'note-low');
        ?>
        <span class="note-badge <?= $cls ?>" style="font-size:15px;padding:6px 14px">⭐ <?= $note ?>/20</span>
        <span style="color:var(--grey);font-size:14px">Par <strong style="color:var(--white)"><?= htmlspecialchars($critique['pseudo']) ?></strong></span>
        <span style="color:var(--grey);font-size:13px">📅 <?= $critique['date_creation'] ?></span>
      </div>
    </div>
    <div class="article-body">
      <?= nl2br(htmlspecialchars($critique['contenu'])) ?>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
