<?php
// Els valors per defecte permeten reutilitzar el layout en pàgines amb poca informació.
$pageTitle = $pageTitle ?? 'Gestor de tasques';
$breadcrumbs = $breadcrumbs ?? [];
// getAll() consumeix els missatges perquè no reapareguin en una petició posterior.
$flashMessages = FlashMessages::getAll();
$alertTypes = [
    'success' => 'success',
    'error' => 'danger',
    'warning' => 'warning',
    'info' => 'info',
];
?>
<!doctype html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= View::escape($pageTitle) ?> | Gestor de tasques</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= View::escape(View::url('/assets/css/style.css')) ?>" rel="stylesheet">
</head>
<body>
<div class="page-shell">
    <nav class="navbar navbar-expand-lg navbar-dark app-navbar">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="<?= View::escape(View::url('/')) ?>">
                <i class="bi bi-check2-square me-2" aria-hidden="true"></i>Gestor de tasques
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Obre la navegació">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavigation">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="<?= View::escape(View::url('/')) ?>">Inici</a>
                    <a class="nav-link" href="<?= View::escape(View::url('/tasques')) ?>">Tasques</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container flex-grow-1 py-4 py-lg-5">
        <?php if ($breadcrumbs !== []): ?>
            <!-- Les pàgines passen només els elements del fil que necessiten mostrar. -->
            <nav aria-label="Fil d'Ariadna" class="mb-4">
                <ol class="breadcrumb">
                    <?php foreach ($breadcrumbs as $crumb): ?>
                        <?php if (isset($crumb['url'])): ?>
                            <li class="breadcrumb-item">
                                <a href="<?= View::escape($crumb['url']) ?>"><?= View::escape($crumb['label']) ?></a>
                            </li>
                        <?php else: ?>
                            <li class="breadcrumb-item active" aria-current="page"><?= View::escape($crumb['label']) ?></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ol>
            </nav>
        <?php endif; ?>

        <?php foreach ($flashMessages as $flash): ?>
            <?php $alertType = $alertTypes[$flash['type']] ?? 'info'; ?>
            <div class="alert alert-<?= View::escape($alertType) ?> alert-dismissible fade show" role="alert">
                <?= View::escape($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tanca"></button>
            </div>
        <?php endforeach; ?>
