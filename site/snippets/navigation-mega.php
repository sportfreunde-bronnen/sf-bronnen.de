<?php
/**
 * Mega menu of a main navigation entry (used by the snippets navigation and navigation-modern): instead of one long list
 * the pages below the entry are shown in columns, one column per group (a page with subpages, e.g. "Allgemeines" below
 * "Gesamtverein"). Pages without subpages are collected in one column without heading (see plugin sfb-navigation).
 * A menu with only one column is a compact menu: it is placed right below its entry. All menus with several columns have the
 * same position: they are aligned to the left edge of the menu bar.
 * On small screens the columns are stacked below each other (mobile menu).
 *
 * Parameters:
 * - $topLevelPage: the main navigation entry
 * - $alignEnd: true if a compact menu is aligned to the right edge of its entry instead of the left one (entries of the right half), default false; ignored by menus with several columns
 */
// external link pages (template "link") are opened in a new tab if wanted
$linkAttributes = fn ($item) => ($item instanceof LinkPage && $item->opensInNewTab()) ? ' target="_blank" rel="noopener"' : '';

$columns = $topLevelPage->megaMenuColumns();
$columnCount = $topLevelPage->megaMenuColumnCount();
$isCompact = $topLevelPage->hasCompactMegaMenu();
$panelClass = 'dropdown-menu mega-menu' . ($isCompact ? ' mega-menu-compact' : '') . ($isCompact && ($alignEnd ?? false) ? ' mega-menu-end' : '');
?>
<?php if ($columnCount > 0): ?>
<div class="<?= $panelClass;?>" style="--mega-cols: <?= $columnCount;?>">
    <div class="mega-menu-grid">
        <?php foreach ($columns as $column): ?>
            <div class="mega-menu-group<?= $column['wide'] ? ' mega-menu-group-wide' : '';?>"<?= $column['title'] !== null ? ' role="group" aria-label="' . esc($column['title'], 'attr') . '"' : '';?>>
                <?php if ($column['title'] !== null): ?>
                    <span class="mega-menu-title"><?= esc($column['title']);?></span>
                <?php endif; ?>
                <div class="mega-menu-list">
                    <?php foreach ($column['pages'] as $item): ?>
                        <a class="dropdown-item<?= $item->isOpen() ? ' active' : '';?>" href="<?= $item->url();?>"<?= $linkAttributes($item);?>><?= esc($item->title()->value());?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>
