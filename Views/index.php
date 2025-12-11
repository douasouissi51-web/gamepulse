<?php ob_start(); 
// Recherche & tri
$q = isset($_GET['q']) ? $_GET['q'] : null;
$sort = isset($_GET['sort']) ? $_GET['sort'] : null;
$stmt = method_exists($jeu, 'searchAndSort') ? $jeu->searchAndSort($q, $sort) : $jeu->read();
// Flag to detect frontoffice view (hide IDs and actions)
$isFront = isset($_GET['source']) && $_GET['source'] === 'front';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0"><i class="bi bi-controller me-2"></i>Liste des jeux</h2>
    <?php if (!$isFront): ?>
    <div>
        <a href="?action=create" class="btn btn-success btn-custom me-2"><i class="bi bi-plus-circle me-2"></i>Ajouter un jeu</a>
        <a href="articles.php" class="btn btn-info btn-custom"><i class="bi bi-newspaper me-2"></i>Articles</a>
        <a href="?action=export_pdf<?= $q?('&q='.urlencode($q)) : '' ?><?= $sort?('&sort='.urlencode($sort)) : '' ?>" class="btn btn-secondary btn-custom ms-2"><i class="bi bi-filetype-pdf me-2"></i>Exporter PDF</a>
    </div>
    <?php endif; ?>
</div>

<form method="get" class="row g-2 mb-3" novalidate>
    <input type="hidden" name="action" value="list" />
    <div class="col-md-6">
        <input type="text" name="q" class="form-control" placeholder="Rechercher (nom, catégorie, plateforme)" value="<?= htmlspecialchars($q ?? '') ?>">
    </div>
    <div class="col-md-4">
        <select name="sort" class="form-select">
            <option value="" <?= ($sort===''||$sort===null)?'selected':'' ?>>Tri par défaut (nom)</option>
            <option value="nom" <?= ($sort==='nom')?'selected':'' ?>>Nom</option>
            <option value="categorie" <?= ($sort==='categorie')?'selected':'' ?>>Catégorie</option>
            <option value="plateforme" <?= ($sort==='plateforme')?'selected':'' ?>>Plateforme</option>
            <option value="reduction_desc" <?= ($sort==='reduction_desc')?'selected':'' ?>>Réduction (desc)</option>
            <option value="reduction_asc" <?= ($sort==='reduction_asc')?'selected':'' ?>>Réduction (asc)</option>
            <option value="id_desc" <?= ($sort==='id_desc')?'selected':'' ?>>ID (desc)</option>
            <option value="id_asc" <?= ($sort==='id_asc')?'selected':'' ?>>ID (asc)</option>
        </select>
    </div>
    <div class="col-md-2 d-grid">
        <button class="btn btn-primary btn-custom" type="submit"><i class="bi bi-search me-2"></i>Appliquer</button>
    </div>
</form>

<?php if ($stmt->rowCount() == 0): ?>
    <div class="alert alert-info text-center">
        <i class="bi bi-info-circle me-2"></i>Aucun jeu pour le moment.
    </div>
<?php else: ?>
    <!-- Desktop Table View -->
    <div class="d-none d-lg-block">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th><i class="bi bi-tag me-1"></i>Nom</th>
                        <th><i class="bi bi-folder me-1"></i>Catégorie</th>
                        <th><i class="bi bi-display me-1"></i>Plateforme</th>
                        <th><i class="bi bi-percent me-1"></i>Réduction</th>
                        <th><i class="bi bi-link-45deg me-1"></i>Lien</th>
                        <?php if (!$isFront): ?><th><i class="bi bi-gear me-1"></i>Actions</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nom']) ?></td>
                        <td><?= htmlspecialchars($row['categorie']) ?></td>
                        <td><?= htmlspecialchars($row['plateforme']) ?></td>
                        <td><span class="badge bg-primary"><?= $row['reduction'] ?> %</span></td>
                        <td>
                            <a href="<?= $row['lien_page_magazin'] ?>" target="_blank" class="btn btn-sm btn-info btn-custom"><i class="bi bi-eye me-1"></i>Voir</a>
                            <?php if ($isFront): ?>
                            <div class="mt-2" data-idjeu="<?= (int)$row['id_jeu'] ?>">
                                <span class="rating" data-idjeu="<?= (int)$row['id_jeu'] ?>"></span>
                                <small class="text-muted ms-2" id="rating-info-<?= (int)$row['id_jeu'] ?>"></small>
                            </div>
                            <?php endif; ?>
                        </td>
                        <?php if (!$isFront): ?>
                        <td>
                            <a href="?action=edit&id=<?= $row['id_jeu'] ?>" class="btn btn-warning btn-sm btn-custom me-1"><i class="bi bi-pencil me-1"></i>Edit</a>
                            <a href="?action=delete&id=<?= $row['id_jeu'] ?>" onclick="return confirm('Supprimer ?')" class="btn btn-danger btn-sm btn-custom"><i class="bi bi-trash me-1"></i>Sup</a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Mobile Card View -->
    <div class="d-lg-none">
        <div class="row">
            <?php $stmt->execute(); while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="col-12 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-tag me-2"></i><?= htmlspecialchars($row['nom']) ?></h5>
                        <p class="card-text mb-2">
                            <strong><i class="bi bi-folder me-1"></i>Catégorie:</strong> <?= htmlspecialchars($row['categorie']) ?><br>
                            <strong><i class="bi bi-display me-1"></i>Plateforme:</strong> <?= htmlspecialchars($row['plateforme']) ?><br>
                            <strong><i class="bi bi-percent me-1"></i>Réduction:</strong> <span class="badge bg-primary"><?= $row['reduction'] ?> %</span>
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="<?= $row['lien_page_magazin'] ?>" target="_blank" class="btn btn-info btn-sm btn-custom"><i class="bi bi-eye me-1"></i>Voir</a>
                            <?php if (!$isFront): ?>
                            <div>
                                <a href="?action=edit&id=<?= $row['id_jeu'] ?>" class="btn btn-warning btn-sm btn-custom me-1"><i class="bi bi-pencil me-1"></i>Edit</a>
                                <a href="?action=delete&id=<?= $row['id_jeu'] ?>" onclick="return confirm('Supprimer ?')" class="btn btn-danger btn-sm btn-custom"><i class="bi bi-trash me-1"></i>Sup</a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
<?php endif; ?>

<?php if ($isFront): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const apiBase = '../public/api/rating.php';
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
<?php endif; ?>

<?php $content = ob_get_clean(); include 'layout.php'; ?>
