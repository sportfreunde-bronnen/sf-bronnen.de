<?php
/**
 * Slide of a card slider for an article ("bericht"): large photo, the text lies on the photo
 *
 * @var \Kirby\Cms\Page $post
 * @var string|null $areaTitle optional: name of the area (e.g. "Fußball"), shown as first chip
 */
$title = (string)$post->title();
$teaser = $post->teaserimage()->isNotEmpty() ? $post->teaserimage()->toFile() : null;
$areaTitle = $areaTitle ?? null;
$tags = $post->getDisplayTags();
if ($areaTitle) {
    // the area is shown on its own, a tag with the same name would only repeat it
    $tags = array_values(array_filter($tags, function ($tag) use ($areaTitle) {
        return mb_strtolower($tag) !== mb_strtolower($areaTitle);
    }));
}
?>
<article class="slide-card">
    <img class="slide-card-media"
         src="<?= $teaser ? $teaser->resize(900)->url() : '/assets/images/blog/blog-thumb-2.jpg';?>"
         alt=""
         loading="lazy"
         draggable="false">
    <?php if ($areaTitle || $tags): ?>
        <ul class="slide-card-tags">
            <?php if ($areaTitle): ?>
                <li class="slide-card-area"><?= esc($areaTitle);?></li>
            <?php endif; ?>
            <?php foreach (array_slice($tags, 0, 1) as $tag): ?>
                <li><?= esc($tag);?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <div class="slide-card-content">
        <time class="slide-card-date" datetime="<?= $post->getDateIso();?>"><i class="fa fa-calendar-o"></i><?= $post->getDateLong();?></time>
        <h3 class="slide-card-title">
            <a class="stretched-link" href="<?= $post->url();?>" title="Zum Artikel: <?= esc($title);?>"><?= esc($title);?></a>
        </h3>
        <p class="slide-card-excerpt"><?= $post->getExcerpt(140);?></p>
        <span class="slide-card-more" aria-hidden="true">Weiterlesen<i class="fa fa-long-arrow-right"></i></span>
    </div>
</article>
