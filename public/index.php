<?php
// public/index.php
require __DIR__ . '/../vendor/autoload.php';
Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function
($pdo) {
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});
$renderPage = static function (string $view, array $data, string $title): void {
Flight::render('partials/header', ['categories' => []], 'header');
Flight::render('partials/footer', [], 'footer');
Flight::render($view, $data, 'contenu');
Flight::render('layout', ['titre' => $title]);
};
Flight::route('/', function () use ($renderPage) {
$renderPage('home', [], 'Accueil');
});
Flight::route('/fiche/@productId', function ($productId) use ($renderPage) {
$renderPage('fiche', ['productId' => (int) $productId], 'Fiche produit');
});
Flight::route('/admin', function () use ($renderPage) {
$renderPage('admin/index', [], 'Administration');
});
Flight::start();