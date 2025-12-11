<?php /* Printable games list view */ ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Liste des jeux (Impression)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    @media print {
      .no-print { display: none !important; }
    }
    body { padding: 20px; }
    h1 { font-size: 1.6rem; }
    table { font-size: 0.95rem; }
  </style>
</head>
<body>
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">Liste des jeux</h1>
    <div class="no-print">
      <button class="btn btn-primary" onclick="window.print()">Imprimer</button>
      <a href="../public/index.php?action=list" class="btn btn-secondary">Retour</a>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Nom</th>
          <th>Catégorie</th>
          <th>Plateforme</th>
          <th>Réduction (%)</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
          <td><?= $row['id_jeu'] ?></td>
          <td><?= htmlspecialchars($row['nom']) ?></td>
          <td><?= htmlspecialchars($row['categorie']) ?></td>
          <td><?= htmlspecialchars($row['plateforme']) ?></td>
          <td><?= $row['reduction'] ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
