<?php if ($page->template()->name() === 'bericht'): ?>
    <title><?= date('d.m.Y', strtotime($page->datum())) . ' - ' . $page->title();?> - <?= $site->title();?></title>
<?php elseif (in_array($page->template()->name(),  ['downloads','aktuelles', 'infos', 'ah', 'kurs', 'mannschaft', 'spielerstatistik', 'svzdownloads', 'svzcontact', 'svzplan'])): ?>
    <?php if (in_array($page->parent()->title(),  ['Förderverein', 'Sportvereinszentrum Bronnen'])): ?>
      <title><?= $page->title(); ?> - <?= $page->parent()->title();?> - <?= $site->title();?></title>
    <?php else: ?>
      <title><?= $page->title(); ?> - <?= $page->parents()->last()->title();?> - <?= $site->title();?></title>
    <?php endif; ?>
<?php else: ?>
    <title><?= $page->title();?> - <?= $site->title();?></title>
<?php endif; ?>