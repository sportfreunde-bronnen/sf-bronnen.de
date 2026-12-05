<?php
/**
 * Menu entries of the modern header (see snippet header-modern), same structure as the classic navigation:
 * top level pages with an optional mega menu of their subpages (one column per group, see snippet navigation-mega).
 */
$topLevelPages = $pages->listed();
$topLevelCount = $topLevelPages->count();
$topLevelIndex = 0;
// external link pages (template "link") are opened in a new tab if wanted
$linkAttributes = fn ($item) => ($item instanceof LinkPage && $item->opensInNewTab()) ? ' target="_blank" rel="noopener"' : '';
?>
<?php foreach ($topLevelPages as $topLevelPage): ?>
    <?php
    $subPages = $topLevelPage->children()->listed();
    // all mega menus with several columns open at the left edge of the menu bar, a compact menu with one column opens below its entry (aligned to the right edge of the entry in the right half)
    $alignRight = $topLevelIndex++ >= ceil($topLevelCount / 2);
    ?>
    <?php if ($subPages->count()): ?>
        <li class="nav-item dropdown mega<?= $topLevelPage->hasCompactMegaMenu() ? ' mega-compact' : '';?><?= $topLevelPage->isOpen() ? ' active' : '';?>">
            <a href="<?= $topLevelPage->url();?>" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><?= $topLevelPage->title();?></a>
            <?php snippet('navigation-mega', ['topLevelPage' => $topLevelPage, 'alignEnd' => $alignRight]); ?>
        </li>
    <?php else: ?>
        <li class="nav-item<?= $topLevelPage->isOpen() ? ' active' : '';?>"><a href="<?= $topLevelPage->url();?>" class="nav-link"<?= $linkAttributes($topLevelPage);?>><?= $topLevelPage->title();?></a></li>
    <?php endif; ?>
<?php endforeach; ?>
