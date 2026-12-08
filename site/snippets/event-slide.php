<?php
/**
 * Slide of a card slider for an event ("veranstaltung"): large photo, the text lies on the photo
 *
 * @var VeranstaltungPage $event
 */
$title = (string)$event->title();
$image = $event->vimage()->isNotEmpty() ? $event->vimage()->toFile() : null;
$area = $event->getAreaTitle();
$short = trim((string)$event->shorttitle());
$time = $event->getTimeLabel();
$place = trim((string)$event->ort());
?>
<article class="slide-card slide-card--event">
    <img class="slide-card-media"
         src="<?= $image ? $image->resize(900)->url() : '/assets/images/blog/blog-thumb-2.jpg';?>"
         alt=""
         loading="lazy"
         draggable="false"<?= $image ? $image->focusStyle() : '';?>>
    <?php if ($event->getStart()): ?>
        <time class="slide-card-badge" datetime="<?= date('Y-m-d', $event->getStart());?>">
            <span class="slide-card-badge-day"><?= $event->getDay();?></span>
            <span class="slide-card-badge-month"><?= $event->getMonthShort();?></span>
        </time>
    <?php endif; ?>
    <?php if ($area !== ''): ?>
        <ul class="slide-card-tags">
            <li class="slide-card-area"><?= esc($area);?></li>
        </ul>
    <?php endif; ?>
    <div class="slide-card-content">
        <h3 class="slide-card-title">
            <a class="stretched-link" href="<?= $event->url();?>" title="Zur Veranstaltung: <?= esc($title);?>"><?= esc($title);?></a>
        </h3>
        <?php if ($short !== ''): ?>
            <p class="slide-card-excerpt"><?= esc($short);?></p>
        <?php endif; ?>
        <ul class="slide-card-meta">
            <li><i class="fa fa-calendar-o"></i><?= $event->getDateLabel();?></li>
            <?php if ($time !== ''): ?>
                <li><i class="fa fa-clock-o"></i><?= $time;?></li>
            <?php endif; ?>
            <?php if ($place !== ''): ?>
                <li><i class="fa fa-map-marker"></i><?= esc($place);?></li>
            <?php endif; ?>
        </ul>
        <span class="slide-card-more" aria-hidden="true">Mehr erfahren<i class="fa fa-long-arrow-right"></i></span>
    </div>
</article>
