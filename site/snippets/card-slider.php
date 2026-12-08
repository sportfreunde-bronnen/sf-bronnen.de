<?php
/**
 * Row of photo cards which snaps card by card (swipe, drag, arrow buttons or arrow keys), see components/_slide-card.scss
 * The cards are the slot, every card in a <div class="card-slider-item"> (snippets news-slide and event-slide).
 * Without JavaScript the track is still a horizontally scrollable row, the controls are revealed by card-slider.js.
 *
 * @var string $label accessible name of the row (e.g. "Kommende Veranstaltungen")
 */
?>
<div class="card-slider" data-card-slider>
    <div class="card-slider-track" data-card-track tabindex="0" role="region" aria-label="<?= esc($label);?>, mit den Pfeiltasten blättern">
        <?= $slot;?>
    </div>

    <div class="card-slider-controls" data-card-controls hidden>
        <div class="card-slider-progress" aria-hidden="true">
            <span class="card-slider-progress-bar" data-card-bar></span>
        </div>
        <div class="card-slider-buttons">
            <button type="button" class="card-slider-btn" data-card-prev aria-label="Zurück blättern"><i class="fa fa-angle-left"></i></button>
            <button type="button" class="card-slider-btn" data-card-next aria-label="Weiter blättern"><i class="fa fa-angle-right"></i></button>
        </div>
    </div>
</div>
