<div class="main-banner" id="top">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6">
                <div class="left-content">
                    <div class="thumb">
                        <div class="inner-content">
                            <h4>We Are Hexashop</h4>
                            <span>Awesome, clean &amp; creative fashion</span>
                            <div class="main-border-button"><a href="#men">Discover More</a></div>
                        </div>
                        <img src="/assets/images/left-banner-image.jpg" alt="Nouvelle collection Hexashop">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="right-content">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="right-first-image"><div class="thumb">
                                <div class="inner-content"><h4>Women</h4><span>Best Clothes For Women</span></div>
                                <div class="hover-content"><div class="inner"><h4>Women</h4><p>Discover the latest styles for every occasion.</p><div class="main-border-button"><a href="#women">Discover More</a></div></div></div>
                                <img src="/assets/images/baner-right-image-01.jpg" alt="Collection femme">
                            </div></div>
                        </div>
                        <div class="col-lg-6">
                            <div class="right-first-image"><div class="thumb">
                                <div class="inner-content"><h4>Men</h4><span>Best Clothes For Men</span></div>
                                <div class="hover-content"><div class="inner"><h4>Men</h4><p>Modern essentials for your wardrobe.</p><div class="main-border-button"><a href="#men">Discover More</a></div></div></div>
                                <img src="/assets/images/baner-right-image-02.jpg" alt="Collection homme">
                            </div></div>
                        </div>
                        <div class="col-lg-6">
                            <div class="right-first-image"><div class="thumb">
                                <div class="inner-content"><h4>Kids</h4><span>Best Clothes For Kids</span></div>
                                <div class="hover-content"><div class="inner"><h4>Kids</h4><p>Comfortable finds for little adventurers.</p><div class="main-border-button"><a href="#kids">Discover More</a></div></div></div>
                                <img src="/assets/images/baner-right-image-03.jpg" alt="Collection enfant">
                            </div></div>
                        </div>
                        <div class="col-lg-6">
                            <div class="right-first-image"><div class="thumb">
                                <div class="inner-content"><h4>Accessories</h4><span>Best Trend Accessories</span></div>
                                <div class="hover-content"><div class="inner"><h4>Accessories</h4><p>Finishing touches for every look.</p><div class="main-border-button"><a href="#explore">Discover More</a></div></div></div>
                                <img src="/assets/images/baner-right-image-04.jpg" alt="Accessoires tendance">
                            </div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$collections = [
    [
        'id' => 'men',
        'title' => "Men's Latest",
        'carousel' => 'men-item-carousel',
        'items' => [
            ['Classic Spring', '$120.00', 'men-01.jpg'],
            ['Air Force 1 X', '$90.00', 'men-02.jpg'],
            ['Love Nana', '$150.00', 'men-03.jpg'],
        ],
    ],
    [
        'id' => 'women',
        'title' => "Women's Latest",
        'carousel' => 'women-item-carousel',
        'items' => [
            ['New Green Jacket', '$75.00', 'women-01.jpg'],
            ['Classic Dress', '$45.00', 'women-02.jpg'],
            ['Spring Collection', '$130.00', 'women-03.jpg'],
        ],
    ],
    [
        'id' => 'kids',
        'title' => "Kid's Latest",
        'carousel' => 'kid-item-carousel',
        'items' => [
            ['School Collection', '$80.00', 'kid-01.jpg'],
            ['Summer Cap', '$12.00', 'kid-02.jpg'],
            ['Classic Kid', '$30.00', 'kid-03.jpg'],
        ],
    ],
];
?>

<?php foreach ($collections as $collection): ?>
<section class="section" id="<?= htmlspecialchars($collection['id'], ENT_QUOTES, 'UTF-8') ?>">
    <div class="container">
        <div class="row"><div class="col-lg-6"><div class="section-heading">
            <h2><?= htmlspecialchars($collection['title'], ENT_QUOTES, 'UTF-8') ?></h2>
            <span>Details to details is what makes Hexashop different from the other themes.</span>
        </div></div></div>
    </div>
    <div class="container"><div class="row"><div class="col-lg-12">
        <div class="<?= htmlspecialchars($collection['carousel'], ENT_QUOTES, 'UTF-8') ?>">
            <div class="owl-<?= $collection['id'] === 'kids' ? 'kid' : htmlspecialchars($collection['id'], ENT_QUOTES, 'UTF-8') ?>-item owl-carousel">
                <?php foreach ($collection['items'] as [$name, $price, $image]): ?>
                <div class="item">
                    <div class="thumb">
                        <div class="hover-content"><ul>
                            <li><a href="/fiche/1" aria-label="Voir <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"><i class="fa fa-eye"></i></a></li>
                            <li><a href="/fiche/1" aria-label="Favoris"><i class="fa fa-star"></i></a></li>
                            <li><a href="/fiche/1" aria-label="Acheter"><i class="fa fa-shopping-cart"></i></a></li>
                        </ul></div>
                        <img src="/assets/images/<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="down-content">
                        <h4><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></h4>
                        <span><?= htmlspecialchars($price, ENT_QUOTES, 'UTF-8') ?></span>
                        <ul class="stars"><li><i class="fa fa-star"></i></li><li><i class="fa fa-star"></i></li><li><i class="fa fa-star"></i></li><li><i class="fa fa-star"></i></li><li><i class="fa fa-star"></i></li></ul>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div></div></div>
</section>
<?php endforeach; ?>

<section class="section" id="explore">
    <div class="container"><div class="row">
        <div class="col-lg-6"><div class="left-content">
            <h2>Explore Our Products</h2>
            <span>You are allowed to use this HexaShop HTML CSS template. Feel free to adapt this layout to your store.</span>
            <div class="quote"><i class="fa fa-quote-left"></i><p>Discover carefully selected styles for every day.</p></div>
            <p>Explore the latest collections for men, women and kids, with accessories to complete every look.</p>
            <div class="main-border-button"><a href="#men">Discover More</a></div>
        </div></div>
        <div class="col-lg-6"><div class="right-content"><div class="row">
            <div class="col-lg-6"><div class="leather"><h4>Leather Bags</h4><span>Latest Collection</span></div></div>
            <div class="col-lg-6"><div class="first-image"><img src="/assets/images/explore-image-01.jpg" alt="Sac en cuir"></div></div>
            <div class="col-lg-6"><div class="second-image"><img src="/assets/images/explore-image-02.jpg" alt="Collection d'accessoires"></div></div>
            <div class="col-lg-6"><div class="types"><h4>Different Types</h4><span>Find your new favorite</span></div></div>
        </div></div></div>
    </div></div>
</section>

<section class="section" id="social">
    <div class="container"><div class="row"><div class="col-lg-12"><div class="section-heading">
        <h2>Social Media</h2><span>Follow Hexashop for the latest collections and inspiration.</span>
    </div></div></div></div>
    <div class="container"><div class="row images">
        <?php foreach (['Fashion', 'New', 'Brand', 'Makeup', 'Leather', 'Bag'] as $index => $label): ?>
        <div class="col-2"><div class="thumb">
            <div class="icon"><a href="https://instagram.com" target="_blank" rel="noopener"><h6><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></h6><i class="fa fa-instagram"></i></a></div>
            <img src="/assets/images/instagram-0<?= $index + 1 ?>.jpg" alt="Hexashop <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>">
        </div></div>
        <?php endforeach; ?>
    </div></div>
</section>
<div class="subscribe" id="subscribe">
    <div class="container"><div class="row">
        <div class="col-lg-8"><div class="section-heading">
            <h2>Subscribe to our newsletter</h2><span>Get the latest news and collection updates.</span>
        </div>
        <form id="subscribe-form" action="#" method="get"><div class="row">
            <div class="col-lg-5"><fieldset><input name="name" type="text" placeholder="Your Name" required></fieldset></div>
            <div class="col-lg-5"><fieldset><input name="email" type="email" placeholder="Your Email Address" required></fieldset></div>
            <div class="col-lg-2"><fieldset><button type="submit" class="main-dark-button" aria-label="Subscribe"><i class="fa fa-paper-plane"></i></button></fieldset></div>
        </div></form></div>
        <div class="col-lg-4"><div class="row">
            <div class="col-6"><ul><li>Store Location:<br><span>Sunny Isles Beach, FL</span></li><li>Phone:<br><span>010-020-0340</span></li><li>Office Location:<br><span>North Miami Beach</span></li></ul></div>
            <div class="col-6"><ul><li>Work Hours:<br><span>07:30 AM - 9:30 PM Daily</span></li><li>Email:<br><span>info@company.com</span></li><li>Social Media:<br><span><a href="#social">Instagram</a></span></li></ul></div>
        </div></div>
    </div></div>
</div>