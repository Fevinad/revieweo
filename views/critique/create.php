<?php require __DIR__ . '/../partials/header.php'; ?>
<div class="page-wrap">
  <div class="page-header">
    <h2>✍️ Publier une critique</h2>
    <a href="/dashboard" class="btn btn-outline btn-sm">← Retour</a>
  </div>

  <div style="background:var(--bg-secondary);border:1px solid var(--border);border-radius:var(--radius);padding:32px">
    <form method="POST" action="/create" enctype="multipart/form-data">

      <div class="form-group">
        <label class="form-label">Titre du jeu</label>
        <input type="text" name="titre" class="form-control" placeholder="Ex: Elden Ring, Zelda TOTK..." required>
      </div>

      <div class="form-group">
        <label class="form-label">Image du jeu (optionnel)</label>
        <div class="upload-area" onclick="document.getElementById('img-input').click()">
          📷 Cliquer pour ajouter une image de jaquette
          <input type="file" id="img-input" name="image" accept="image/*" style="display:none" onchange="previewImage(this)">
        </div>
        <img id="img-preview" class="img-preview" alt="Aperçu">
      </div>

      <div class="form-group">
        <label class="form-label">Note /20</label>
        <div class="note-slider-wrap">
          <input type="range" name="note" id="note-slider" min="0" max="20" value="10" oninput="document.getElementById('note-val').textContent=this.value+'/20'">
          <span class="note-val" id="note-val">10/20</span>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Catégories</label>
        <div class="cat-pills">
          <?php foreach ($categories as $cat): ?>
            <label class="cat-pill">
              <input type="checkbox" name="categories[]" value="<?= $cat['id'] ?>">
              <span><?= htmlspecialchars($cat['nom']) ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Critique</label>
        <textarea name="contenu" class="form-control" placeholder="Décris ton expérience de jeu, les points forts, les points faibles..." required></textarea>
      </div>

      <div style="display:flex;gap:10px;margin-top:6px">
        <button type="submit" class="btn btn-primary">🚀 Publier</button>
        <a href="/dashboard" class="btn btn-outline">Annuler</a>
      </div>
    </form>
  </div>
</div>

<script>
function previewImage(input) {
  const preview = document.getElementById('img-preview');
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>

<?php require __DIR__ . '/../partials/footer.php'; ?>
