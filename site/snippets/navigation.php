<?php if (EXTRACT_CONTENT === false): ?>
<?php
// external link pages (template "link") are opened in a new tab if wanted
$linkAttributes = fn ($item) => ($item instanceof LinkPage && $item->opensInNewTab()) ? ' target="_blank" rel="noopener"' : '';
$topLevelPages = $pages->listed();
$topLevelCount = $topLevelPages->count();
$topLevelIndex = 0;
?>
<nav id="nav" class="main-menu navbar navbar-expand-md rounded-0">
    <div class="container ps-sm-0 pe-sm-0">
        <div class="col-12 col-md-10 px-3 ps-md-0">
            <button class="navbar-toggler ms-auto ps-0 collapsed" type="button" data-bs-toggle="collapse" data-bs-target=".navbar-cat-collapse" aria-controls=".navbar-cat-collapse" aria-expanded="false" aria-badge="Toggle navigation">
                <span class="navbar-toggler-icon fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse navbar-cat-collapse animation">
                <ul class="nav navbar-nav text-weight-bold">
                    <?php foreach($topLevelPages as $page): ?>
                        <?php // all mega menus with several columns open at the left edge of the menu bar, a compact menu with one column opens below its entry (aligned to the right edge of the entry in the right half) ?>
                        <?php $alignRight = $topLevelIndex++ >= ceil($topLevelCount / 2); ?>
                        <?php if ($page->children()->listed()->count()): ?>
                            <li class="nav-item dropdown mega<?= $page->hasCompactMegaMenu() ? ' mega-compact' : '';?><?= ($page->isOpen()) ? ' active show' : '';?>">
                                <a href="<?= $page->url();?>" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><?= $page->title();?> <i class="fa fa-angle-down"></i></a>
                                <?php snippet('navigation-mega', ['topLevelPage' => $page, 'alignEnd' => $alignRight]); ?>
                            </li>
                        <?php else: ?>
                            <li class="nav-item<?= ($page->isOpen()) ? ' active' : '';?>"><a href="<?= $page->url();?>" class="nav-link"<?= $linkAttributes($page);?>><?= $page->title();?></a></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <div id="departmentViewScroll" class="d-none d-md-block invisible">
            <?php snippet('department');?>
            <img src="/assets/images/sfb/skill-sfb-108.png" class=""/>
        </div>
    </div>
</nav>
<?php endif; ?>