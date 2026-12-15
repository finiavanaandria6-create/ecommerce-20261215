<header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <a href="/" class="logo">
                        <img src="/assets/images/logo.png" alt="Hexashop">
                    </a>
                    <ul class="nav">
                        <li class="scroll-to-section"><a href="#top" class="active">Home</a></li>
                        <?php foreach ($categories as $category): ?>
                        <li><a href="/categorie/<?= (int) $category['id'] ?>"><?= htmlspecialchars($category['nom'], ENT_QUOTES, 'UTF-8') ?></a></li>
                        <?php endforeach; ?>
                        <li class="scroll-to-section"><a href="#explore">Explore</a></li>
                        <li><a href="/admin">Administration</a></li>
                    </ul>
                    <a class="menu-trigger" href="#"><span>Menu</span></a>
                </nav>
            </div>
        </div>
    </div>
</header>
