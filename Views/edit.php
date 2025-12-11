<?php ob_start(); ?>
<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h2 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Modifier : <?= htmlspecialchars($jeu->nom) ?></h2>
            </div>
            <div class="card-body">
                <form method="post" novalidate>
                    <div class="mb-3">
                        <label for="nom" class="form-label"><i class="bi bi-tag me-1"></i>Nom du jeu</label>
                        <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($jeu->nom) ?>" class="form-control" placeholder="Entrez le nom du jeu" required>
                    </div>
                    <div class="mb-3">
                        <label for="categorie" class="form-label"><i class="bi bi-folder me-1"></i>Catégorie</label>
                        <input type="text" name="categorie" id="categorie" value="<?= htmlspecialchars($jeu->categorie) ?>" class="form-control" placeholder="Entrez la catégorie" required>
                    </div>
                    <div class="mb-3">
                        <label for="plateforme" class="form-label"><i class="bi bi-display me-1"></i>Plateforme</label>
                        <input type="text" name="plateforme" id="plateforme" value="<?= htmlspecialchars($jeu->plateforme) ?>" class="form-control" placeholder="Entrez la plateforme" required>
                    </div>
                    <div class="mb-3">
                        <label for="reduction" class="form-label"><i class="bi bi-percent me-1"></i>Réduction (%)</label>
                        <input type="number" name="reduction" id="reduction" value="<?= $jeu->reduction ?>" class="form-control" min="0" max="100">
                    </div>
                    <div class="mb-4">
                        <label for="lien_page_magazin" class="form-label"><i class="bi bi-link-45deg me-1"></i>Lien vers la page magasin</label>
                        <input type="url" name="lien_page_magazin" id="lien_page_magazin" value="<?= htmlspecialchars($jeu->lien_page_magazin) ?>" class="form-control" placeholder="https://..." required>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-warning btn-custom me-md-2"><i class="bi bi-check-circle me-2"></i>Mettre à jour</button>
                        <a href="../public/index.php" class="btn btn-secondary btn-custom"><i class="bi bi-arrow-left me-2"></i>Retour</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); include 'layout.php'; ?>
