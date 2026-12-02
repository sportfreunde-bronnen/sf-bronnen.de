<?php
/**
 * Downloads of the Sportvereinszentrum (SVZ), subpage "downloads" of the SVZ page.
 *
 * The files (usage contract, price list, house rules, ...) are grouped in categories and maintained in the panel
 * (page "SVZ Downloads" below the SVZ page). The page is linked by the button "Nutzungsvertrag & Preisliste" of the SVZ page.
 *
 * @var SvzdownloadsPage $page
 */

$svzUrl = $page->parent()->url();
$contactUrl = SvzDomain::contactUrl();
?>
<?php snippet('header', ['styles' => ['svz']]); ?>
<div class="page page--svz">
<div class="svz svz--form svz--downloads">

    <section class="svz-formhead">
        <div class="container">
            <a href="<?= $svzUrl;?>" class="svz-formhead__back"><i class="fa fa-angle-left" aria-hidden="true"></i> Zurück zum Sportvereinszentrum</a>
            <p class="svz-eyebrow svz-eyebrow--light">Sportvereinszentrum Bronnen</p>
            <h1 class="svz-formhead__title"><?= $page->title() . APPEND_TITLE;?></h1>
            <?php if ($page->headline()->isNotEmpty()): ?>
                <p class="svz-formhead__lead"><?= $page->headline()->esc();?></p>
            <?php endif; ?>
        </div>
    </section>

    <section class="svz-formwrap">
        <div class="container">
            <div class="svz-formcard">
                <?php snippet('download-groups', ['page' => $page]); ?>
            </div>
        </div>
    </section>

</div>
</div>
<?php snippet('footer'); ?><?php snippet('close'); ?>
