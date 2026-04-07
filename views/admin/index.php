<?php require __DIR__ . '/../partials/header.php'; ?>
<div class="admin-wrap">
  <div class="page-header">
    <h2>⚙️ Administration</h2>
    <span style="color:var(--grey);font-size:14px"><?= count($critiques) ?> critiques · <?= count($users) ?> utilisateurs</span>
  </div>

  <!-- CRITIQUES -->
  <div class="admin-section">
    <h3>📋 Toutes les critiques</h3>
    <div class="table-card">
      <table>
        <thead>
          <tr><th>Titre</th><th>Auteur</th><th>Note</th><th>Date</th><th>Épinglée</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($critiques as $c):
            $note = (int)$c['note'];
            $cls = $note >= 15 ? 'note-high' : ($note >= 10 ? 'note-mid' : 'note-low');
          ?>
          <tr>
            <td style="font-weight:600"><?= htmlspecialchars($c['titre']) ?></td>
            <td style="color:var(--grey)"><?= htmlspecialchars($c['pseudo']) ?></td>
            <td><span class="note-badge <?= $cls ?>">⭐ <?= $note ?>/20</span></td>
            <td style="color:var(--grey);font-size:13px"><?= $c['date_creation'] ?></td>
            <td><?= $c['epingle'] ? '<span style="color:var(--yellow)">⭐ Oui</span>' : '<span style="color:var(--grey)">Non</span>' ?></td>
            <td>
              <div style="display:flex;gap:6px;flex-wrap:wrap">
                <a href="/admin/epingle?id=<?= $c['id'] ?>" class="btn btn-sm btn-warn-soft">
                  <?= $c['epingle'] ? '📌 Désépingler' : '⭐ Épingler' ?>
                </a>
                <a href="/delete?id=<?= $c['id'] ?>" class="btn btn-sm btn-danger-soft" onclick="return confirm('Supprimer ?')">🗑</a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- UTILISATEURS -->
  <div class="admin-section">
    <h3>👥 Gestion des utilisateurs</h3>
    <div class="table-card">
      <table>
        <thead>
          <tr><th>Pseudo</th><th>Email</th><th>Rôle</th><th>Changer le rôle</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php
          $roles = [0 => ['label' => 'Utilisateur', 'color' => 'var(--grey)'],
                    1 => ['label' => 'Critique',     'color' => 'var(--blue)'],
                    2 => ['label' => 'Admin',         'color' => 'var(--green)']];
          foreach ($users as $u): ?>
          <tr>
            <td style="font-weight:600"><?= htmlspecialchars($u['pseudo']) ?></td>
            <td style="color:var(--grey);font-size:13px"><?= htmlspecialchars($u['email']) ?></td>
            <td>
              <span style="color:<?= $roles[$u['role']]['color'] ?? 'var(--grey)' ?>;font-weight:600;font-size:13px">
                <?= $roles[$u['role']]['label'] ?? 'Inconnu' ?>
              </span>
            </td>
            <td>
              <form method="POST" action="/admin/role" style="display:flex;gap:8px;align-items:center">
                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                <select name="role" class="form-control" style="width:140px;padding:6px 10px;font-size:13px;background:var(--bg-primary);border:1px solid var(--border);color:var(--white);border-radius:var(--radius-sm)">
                  <?php foreach ($roles as $val => $r): ?>
                    <option value="<?= $val ?>" <?= $u['role'] == $val ? 'selected' : '' ?>><?= $r['label'] ?></option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-sm btn-primary">OK</button>
              </form>
            </td>
            <td>
              <a href="/admin/delete-user?id=<?= $u['id'] ?>" class="btn btn-sm btn-danger-soft" onclick="return confirm('Supprimer cet utilisateur ?')">🗑</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
