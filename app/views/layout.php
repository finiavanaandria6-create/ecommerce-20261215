<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre ?? 'E-commerce', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/public/assets/css/font-awesome.css">
    <link rel="stylesheet" href="/public/assets/css/templatemo-hexashop.css">
</head>
<body>
    <?= $header ?? '' ?>
    <main><?= $contenu ?? '' ?></main>
    <?= $footer ?? '' ?>

    <script src="/public/assets/js/jquery-2.1.0.min.js"></script>
    <script src="/public/assets/js/bootstrap.min.js"></script>
</body>
</html>
