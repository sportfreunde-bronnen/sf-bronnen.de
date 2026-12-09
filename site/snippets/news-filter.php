<?php
/**
 * Topic filter of the article overviews ("Aktuelles" and the press page): one chip per topic with the number of articles.
 * The chips only carry the group name (data-group), the page filters its grid with it (Shuffle). The active chip, the
 * pressed state and the swipeable row on small screens come from news-filter.js, see components/_articles.scss.
 * It is deliberately no <nav>: custom.js pins every <nav> element to the top of the window while scrolling.
 *
 * @var int[]  $tags   number of articles by topic, in the order of the chips (most articles first)
 * @var int    $total  number of all articles
 * @var string $active group which is active when the page is loaded ("all" or a topic, e.g. from ?tag=)
 */
$active = $active ?? 'all';
?>
<div class="news-filter" role="group" aria-label="Beiträge nach Thema filtern" data-news-filter>
    <span class="news-filter-label"><i class="fa fa-filter" aria-hidden="true"></i>Thema</span>
    <ul class="news-filter-list" id="article-filter">
        <li>
            <button type="button" class="article-filter-chip<?= ('all' === $active) ? ' active' : '';?>" data-group="all" aria-pressed="<?= ('all' === $active) ? 'true' : 'false';?>">
                Alles<span class="article-filter-count"><?= $total;?></span>
            </button>
        </li>
        <?php foreach ($tags as $tag => $count): ?>
            <li>
                <button type="button" class="article-filter-chip<?= ((string)$tag === (string)$active) ? ' active' : '';?>" data-group="<?= esc($tag, 'attr');?>" aria-pressed="<?= ((string)$tag === (string)$active) ? 'true' : 'false';?>">
                    <?= esc($tag);?><span class="article-filter-count"><?= $count;?></span>
                </button>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
