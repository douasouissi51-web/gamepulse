<?php ob_start(); ?>
<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h2 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Ajouter un article</h2>
            </div>
            <div class="card-body">
                <form method="post" novalidate>
                    <div class="mb-3">
                        <label for="titre" class="form-label"><i class="bi bi-type-h1 me-1"></i>Titre de l'article</label>
                        <input type="text" name="titre" id="titre" class="form-control" placeholder="Entrez le titre de l'article" required>
                    </div>
                    <div class="mb-3">
                        <label for="nom_auteur" class="form-label"><i class="bi bi-person me-1"></i>Nom de l'auteur</label>
                        <input type="text" name="nom_auteur" id="nom_auteur" class="form-control" placeholder="Entrez le nom de l'auteur" required>
                    </div>
                    <div class="mb-4">
                        <label for="contenu" class="form-label"><i class="bi bi-file-text me-1"></i>Contenu de l'article</label>
                        <textarea name="contenu" id="contenu" class="form-control" rows="8" placeholder="Entrez le contenu de l'article" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="id_jeu" class="form-label"><i class="bi bi-controller me-1"></i>Associer à un jeu (optionnel)</label>
                        <select name="id_jeu" id="id_jeu" class="form-select">
                            <option value="">-- Aucun --</option>
                                                        <?php 
                                                        // Load games for selection
                                                        require_once '../config/database.php';
                                                        require_once '../Models/jeu.php';
                                                        $db = (new Database())->getConnection();
                            $jeuModel = new Jeu($db);
                            $gamesStmt = $jeuModel->read();
                            while($g = $gamesStmt->fetch(PDO::FETCH_ASSOC)):
                            ?>
                              <option value="<?= $g['id_jeu'] ?>"><?= htmlspecialchars($g['nom']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-success btn-custom me-md-2"><i class="bi bi-check-circle me-2"></i>Ajouter</button>
                        <a href="articles.php" class="btn btn-secondary btn-custom"><i class="bi bi-arrow-left me-2"></i>Retour</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); include 'layout.php'; ?>
