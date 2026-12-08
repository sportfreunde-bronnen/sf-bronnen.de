<?php snippet('header'); ?>
<div class="page page--downloads">
    <?php snippet('h1'); ?>
    <div class="main-container container ps-sm-0 pe-sm-0 text-xs-center text-sm-center text-md-start">
        <h2 class="main-heading-1 text-spl-color text-weight-normal text-center text-lg-start"><?= $page->headline();?></h2>
        <?php snippet('download-groups', ['page' => $page]); ?>
    </div>
</div>
<?php snippet('footer'); ?><?php snippet('close'); ?>

