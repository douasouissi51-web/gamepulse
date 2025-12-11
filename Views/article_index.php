<?php ob_start(); $stmt = $article->read(); $isFront = isset($_GET['source']) && $_GET['source'] === 'front'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0"><i class="bi bi-newspaper me-2"></i>Liste des articles</h2>
    <?php if (!$isFront): ?>
    <a href="articles.php?action=article_create" class="btn btn-success btn-custom"><i class="bi bi-plus-circle me-2"></i>Ajouter un article</a>
    <?php endif; ?>
</div>

<?php if ($stmt->rowCount() == 0): ?>
    <div class="alert alert-info text-center">
        <i class="bi bi-info-circle me-2"></i>Aucun article pour le moment.
    </div>
<?php else: ?>
    <!-- Desktop Table View -->
    <div class="d-none d-lg-block">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <?php if (!$isFront): ?><th><i class="bi bi-hash me-1"></i>ID</th><?php endif; ?>
                        <th><i class="bi bi-type-h1 me-1"></i>Titre</th>
                        <th><i class="bi bi-person me-1"></i>Auteur</th>
                        <th><i class="bi bi-file-text me-1"></i>Contenu (aperçu)</th>
                        <th><i class="bi bi-controller me-1"></i>Jeu lié</th>
                        <?php if (!$isFront): ?><th><i class="bi bi-gear me-1"></i>Actions</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <?php if (!$isFront): ?><td><?= $row['id_article'] ?></td><?php endif; ?>
                        <td><?= htmlspecialchars($row['titre']) ?></td>
                        <td><?= htmlspecialchars($row['nom_auteur']) ?></td>
                        <td><?= htmlspecialchars(substr($row['contenu'], 0, 100)) ?>...</td>
                        <td><?= htmlspecialchars($row['nom_jeu'] ?? '') ?></td>
                        <?php if (!$isFront): ?>
                        <td>
                            <a href="articles.php?action=article_edit&id=<?= $row['id_article'] ?>" class="btn btn-warning btn-sm btn-custom me-1"><i class="bi bi-pencil me-1"></i>Edit</a>
                            <a href="articles.php?action=article_delete&id=<?= $row['id_article'] ?>" onclick="return confirm('Supprimer ?')" class="btn btn-danger btn-sm btn-custom"><i class="bi bi-trash me-1"></i>Sup</a>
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
                        <h5 class="card-title"><i class="bi bi-type-h1 me-2"></i><?= htmlspecialchars($row['titre']) ?></h5>
                        <p class="card-text mb-2">
                            <strong><i class="bi bi-person me-1"></i>Auteur:</strong> <?= htmlspecialchars($row['nom_auteur']) ?><br>
                            <strong><i class="bi bi-file-text me-1"></i>Contenu:</strong> <?= htmlspecialchars(substr($row['contenu'], 0, 150)) ?>...
                            <br><strong><i class="bi bi-controller me-1"></i>Jeu lié:</strong> <?= htmlspecialchars($row['nom_jeu'] ?? '') ?>
                        </p>
                        <?php if (!$isFront): ?>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <a href="articles.php?action=article_edit&id=<?= $row['id_article'] ?>" class="btn btn-warning btn-sm btn-custom me-1"><i class="bi bi-pencil me-1"></i>Edit</a>
                                <a href="articles.php?action=article_delete&id=<?= $row['id_article'] ?>" onclick="return confirm('Supprimer ?')" class="btn btn-danger btn-sm btn-custom"><i class="bi bi-trash me-1"></i>Sup</a>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
<?php endif; ?>

<?php $content = ob_get_clean(); include 'layout.php'; ?>
