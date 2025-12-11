<?php ob_start(); $stmt = $article->read(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="mb-0"><i class="bi bi-newspaper me-2"></i>Articles</h2>
</div>
<?php if ($stmt->rowCount() == 0): ?>
  <div class="alert alert-info text-center">Aucun article pour le moment.</div>
<?php else: ?>
<div class="table-responsive">
  <table class="table table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th>Titre</th>
        <th>Auteur</th>
        <th>Contenu (aperçu)</th>
        <th>Jeu lié</th>
        <th>Note</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
      <tr>
        <td><?= htmlspecialchars($row['titre']) ?></td>
        <td><?= htmlspecialchars($row['nom_auteur']) ?></td>
        <td><?= htmlspecialchars(substr($row['contenu'], 0, 100)) ?>...</td>
        <td><?= htmlspecialchars($row['nom_jeu'] ?? '') ?></td>
        <td>
          <?php if (!empty($row['id_jeu'])): ?>
            <span class="rating" data-idjeu="<?= (int)$row['id_jeu'] ?>"></span>
            <small class="text-muted ms-2" id="rating-info-<?= (int)$row['id_jeu'] ?>"></small>
          <?php else: ?>
            <span class="text-muted">—</span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>
<script>
// Interactive ratings for the linked game on the articles list
document.addEventListener('DOMContentLoaded', function() {
  const apiBase = '/api/rating.php';
  function renderStars(container, avg, votes, idJeu) {
    container.innerHTML = '';
    const rounded = Math.round(avg);
    for (let i=1; i<=5; i++) {
      const s = document.createElement('span');
      s.textContent = i <= rounded ? '★' : '☆';
      s.style.cursor = 'pointer';
      s.style.color = '#fc3f00';
      s.style.fontSize = '18px';
      s.addEventListener('click', () => submitRating(idJeu, i));
      container.appendChild(s);
    }
    const info = document.getElementById('rating-info-' + idJeu);
    if (info) info.textContent = (avg ? avg.toFixed(2) : '0') + ' / 5 (' + votes + ' votes)';
  }
  async function fetchAvg(idJeu) {
    const res = await fetch(apiBase + '?id_jeu=' + idJeu);
    if (!res.ok) return { avg_stars: 0, votes: 0 };
    return res.json();
  }
  async function submitRating(idJeu, stars) {
    try {
      const res = await fetch(apiBase, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id_jeu: idJeu, stars }) });
      const data = await res.json();
      const container = document.querySelector('.rating[data-idjeu="' + idJeu + '"]');
      if (container) renderStars(container, data.avg_stars || 0, data.votes || 0, idJeu);
    } catch (e) { console.error(e); }
  }
  document.querySelectorAll('.rating').forEach(async (el) => {
    const idJeu = parseInt(el.getAttribute('data-idjeu'), 10);
    if (!isNaN(idJeu)) {
      const data = await fetchAvg(idJeu);
      renderStars(el, data.avg_stars || 0, data.votes || 0, idJeu);
    }
  });
});
</script>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>