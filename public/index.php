<?php
// public/index.php
require __DIR__ . '/../vendor/autoload.php';
Flight::set('flight.views.path', __DIR__ . '/../app/views');
require_once __DIR__ . '/../app/models/categorie.php';
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function
($pdo) {
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});
function page(string $view, array $data = [], string $title = 'Hexashop'): void
{
	$categories = liste_categories();
	Flight::render('partials/header', ['categories' => $categories], 'header');
	Flight::render('partials/footer', [], 'footer');
	Flight::render($view, $data, 'contenu');
	Flight::render('layout', ['titre' => $title]);
}

Flight::route('/', function () {
	page('home', [], 'Accueil | Hexashop');
});
Flight::route('/fiche/@productId', function ($productId) {
	page('fiche', ['productId' => (int) $productId], 'Fiche produit | Hexashop');
});
Flight::route('/categorie/@id', function ($id) {
	$category = null;
	foreach (liste_categories() as $item) {
		if ((int) $item['id'] === (int) $id) {
			$category = $item;
			break;
		}
	}

	if ($category === null) {
		Flight::notFound();
		return;
	}

	page('categorie', ['categorie' => $category], $category['nom'] . ' | Hexashop');
});
Flight::route('/admin', function () {
	page('admin/index', [], 'Administration | Hexashop');
});
Flight::start();