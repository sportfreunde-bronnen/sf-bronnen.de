<?php if ($page->template()->name() === 'bericht'): ?>
    <title><?= date('d.m.Y', strtotime($page->datum())) . ' - ' . $page->title();?> - <?= $site->title();?></title>
<?php elseif (in_array($page->template()->name(),  ['downloads','aktuelles', 'infos', 'ah', 'kurs', 'mannschaft', 'spielerstatistik'])): ?>
    <?php if ($page->parent()->title() == 'Förderverein'): ?>
      <title><?= $page->title(); ?> - <?= $page->parent()->title();?> - <?= $site->title();?></title>
    <?php else: ?>
      <title><?= $page->title(); ?> - <?= $page->parents()->last()->title();?> - <?= $site->title();?></title>
    <?php endif; ?>
<?php else: ?>
    <title><?= $page->title();?> - <?= $site->title();?></title>
<?php endif; ?>