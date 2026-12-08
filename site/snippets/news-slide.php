<?php
/**
 * Card for an article ("bericht"): large photo, the text lies on the photo.
 * Used as slide of a card slider (start page) and as card of the article overview (templates/aktuelles.php)
 *
 * @var \Kirby\Cms\Page $post
 * @var string|null $areaTitle optional: name of the area (e.g. "Fußball"), shown as first chip
 * @var int $tagLimit optional: number of topic chips (default 1)
 * @var bool $featured optional: wide card for the latest article of the overview, labelled "Neuester Beitrag"
 */
$title = (string)$post->title();
$teaser = $post->teaserimage()->isNotEmpty() ? $post->teaserimage()->toFile() : null;
$areaTitle = $areaTitle ?? null;
$tagLimit = $tagLimit ?? 1;
$featured = $featured ?? false;
// the wide card of the overview stands in front of the first headline of the page
$headingTag = $featured ? 'h2' : 'h3';
$tags = $post->getDisplayTags();
if ($areaTitle) {
    // the area is shown on its own, a tag with the same name would only repeat it
    $tags = array_values(array_filter($tags, function ($tag) use ($areaTitle) {
        return mb_strtolower($tag) !== mb_strtolower($areaTitle);
    }));
}
?>
<article class="slide-card<?= $featured ? ' slide-card--featured' : '';?>">
    <img class="slide-card-media"
         src="<?= $teaser ? $teaser->resize($featured ? 1500 : 900)->url() : '/assets/images/blog/blog-thumb-2.jpg';?>"
         alt=""
         loading="lazy"
         draggable="false"<?= $teaser ? $teaser->focusStyle() : '';?>>
    <?php if ($featured || $areaTitle || $tags): ?>
        <ul class="slide-card-tags">
            <?php if ($featured): ?>
                <li class="slide-card-area"><i class="fa fa-star-o"></i>Neuester Beitrag</li>
            <?php endif; ?>
            <?php if ($areaTitle): ?>
                <li class="slide-card-area"><?= esc($areaTitle);?></li>
            <?php endif; ?>
            <?php foreach (array_slice($tags, 0, $tagLimit) as $tag): ?>
                <li><?= esc($tag);?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <div class="slide-card-content">
        <time class="slide-card-date" datetime="<?= $post->getDateIso();?>"><i class="fa fa-calendar-o"></i><?= $post->getDateLong();?></time>
        <<?= $headingTag;?> class="slide-card-title">
            <a class="stretched-link" href="<?= $post->url();?>" title="Zum Artikel: <?= esc($title);?>"><?= esc($title);?></a>
        </<?= $headingTag;?>>
        <p class="slide-card-excerpt"><?= $post->getExcerpt($featured ? 260 : 140);?></p>
        <span class="slide-card-more" aria-hidden="true">Weiterlesen<i class="fa fa-long-arrow-right"></i></span>
    </div>
</article>
