<?php
/**
 * Breadcrumb below the title of the page banner: start page > main area > group > current page.
 *
 * The trail is built from the page hierarchy (the same structure as the main navigation). Groups like "Allgemeines" are
 * pages of their own (they show their subpages as tree), so every step except the current page is a link.
 * Only the current page is not linked, it is marked with aria-current.
 */
$crumbs = [];
// parents() starts with the closest parent, the trail starts with the root
foreach ($page->parents()->flip() as $parent) {
    // the start page is always the first step, it must not appear twice
    if ($parent->isHomePage()) {
        continue;
    }
    $crumbs[] = $parent;
}
$position = 1;
?>
<nav class="banner-breadcrumb" aria-label="Brotkrumen-Navigation">
    <ol class="banner-breadcrumb__list" itemscope itemtype="https://schema.org/BreadcrumbList">
        <li class="banner-breadcrumb__item banner-breadcrumb__item--home" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
            <a class="banner-breadcrumb__link" href="<?= $site->url();?>" itemprop="item">
                <i class="fa fa-home" aria-hidden="true"></i><span class="visually-hidden" itemprop="name">Startseite</span>
            </a>
            <meta itemprop="position" content="<?= $position++;?>">
        </li>
        <?php foreach ($crumbs as $crumb): ?>
            <li class="banner-breadcrumb__item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a class="banner-breadcrumb__link" href="<?= $crumb->url();?>" itemprop="item"><span itemprop="name"><?= $crumb->title()->esc();?></span></a>
                <meta itemprop="position" content="<?= $position++;?>">
            </li>
        <?php endforeach; ?>
        <li class="banner-breadcrumb__item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
            <span class="banner-breadcrumb__current" aria-current="page" itemprop="name"><?= $page->title()->esc();?></span>
            <meta itemprop="position" content="<?= $position;?>">
        </li>
    </ol>
</nav>
