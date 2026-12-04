<?php snippet('header'); ?>
<?php snippet('h1'); ?>
<div class="page">
    <div class="main-container container ps-sm-0 pe-sm-0 page--blog">
        <?php $firstArticle = $page->getArticles()->first();?>
        <?php if ($firstArticle): ?>
            <?php snippet('news-slide', ['post' => $firstArticle, 'featured' => true, 'tagLimit' => 3]); ?>
        <?php endif; ?>

        <h2 class="blog-section-title" id="archive--headline">Archiv</h2>
        <?php if ($page->children()->listed()->count() > 0): ?>
            <?php snippet('news-filter', ['tags' => $page->getTagCounts(), 'total' => $page->children()->listed()->count(), 'active' => $page->getActiveTagGroup()]); ?>
            <div class="row blog-post" id="article-grid">
                <?php foreach ($page->getArticles()->slice(0, 1000) as $post): ?>
                    <div class="col-xxl-3 col-lg-4 col-md-6 col-sm-12 article-grid-item" data-groups='<?= $post->getNewsGroupsAsShuffleArray();?>'>
                        <?php snippet('news-slide', ['post' => $post, 'tagLimit' => 2]); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="blog-empty">Aktuell sind keine Berichte vorhanden.</p>
        <?php endif; ?>
    </div>
</div>
<?php snippet('footer', ['scripts' => ['news-filter']]); ?>
<script>
  $(function() {
    var $grid = $('#article-grid');
    $grid.shuffle({
      itemSelector: '.article-grid-item',
      speed: 500,
      group: '<?= $page->getActiveTagGroup();?>'
    });
    // the active chip is set by news-filter.js
    $('#article-filter [data-group]').click(function (e) {
      // get group name from clicked item
      var groupName = $(this).attr('data-group');
      // reshuffle grid
      $grid.shuffle('shuffle', groupName);
    });

    <?php if ($page->isInitialFiltering()): ?>
        $([document.documentElement, document.body]).animate({
          scrollTop: $("#archive--headline").offset().top - 80
        }, 1000);
    <?php endif; ?>

  });
</script>
<?php snippet('close'); ?>
