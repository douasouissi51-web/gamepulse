<?php ob_start(); $stmt = method_exists($jeu, 'searchAndSort') ? $jeu->searchAndSort($q ?? null, $sort ?? null) : $jeu->read(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="mb-0"><i class="bi bi-controller me-2"></i>Jeux</h2>
</div>
<?php if ($stmt->rowCount() == 0): ?>
  <div class="alert alert-info text-center">Aucun jeu pour le moment.</div>
<?php else: ?>
<div class="table-responsive">
  <table class="table table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th>Nom</th>
        <th>Catégorie</th>
        <th>Plateforme</th>
        <th>Réduction</th>
        <th>Lien</th>
        <th>Note</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
      <tr>
        <td><?= htmlspecialchars($row['nom']) ?></td>
        <td><?= htmlspecialchars($row['categorie']) ?></td>
        <td><?= htmlspecialchars($row['plateforme']) ?></td>
        <td><span class="badge bg-primary"><?= $row['reduction'] ?> %</span></td>
        <td><a href="<?= $row['lien_page_magazin'] ?>" target="_blank" class="btn btn-sm btn-info btn-custom">Voir</a></td>
        <td>
          <span class="rating" data-idjeu="<?= (int)$row['id_jeu'] ?>"></span>
          <small class="text-muted ms-2" id="rating-info-<?= (int)$row['id_jeu'] ?>"></small>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>
<script>
// ratings (same as in main view)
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
    const data = await fetchAvg(idJeu);
    renderStars(el, data.avg_stars || 0, data.votes || 0, idJeu);
  });
});
</script>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>