<?php
/**
 * Decorative, very faint background of the footer: the names of the founding members of the club.
 *
 * The names run as one continuous, slightly slanted text block behind the footer content (see `.footer-founders`
 * in frontend/src/sass/components/_footer.scss). The list is repeated, so the block fills a footer of any size.
 * It is purely ornamental, so it is hidden from assistive technologies and cannot be selected or clicked.
 */
$founders = [
    'Konstantin Aubele',
    'Franz Brack',
    'Fritz Brack',
    'Josef Brack',
    'Jakob Brack',
    'Jakob Dorm',
    'Josef Feger',
    'Alfons Fahleker',
    'Stefan Hammer',
    'Hans Joos',
    'Paul Joos',
    'Franz Kastner',
    'Hans Lebherz',
    'Alois Mangold',
    'Georg Peisker',
    'Franz Rehm',
    'Georg Rehm',
    'Ludwig Rieber',
    'Paul Rohmer sen.',
    'Paul Schick',
    'Rudolf Schick',
    'Josef Schick',
    'Wilhelm Schmid',
    'Andreas Seeburger',
    'Emil Seeburger',
    'Franz Seeburger',
    'Georg Seeburger',
    'Gustav Seeburger',
    'Wilhelm Wenten',
];

// How often the whole list is repeated (a wide and tall footer needs more lines than a narrow one)
$repeat = 8;
?>
<div class="footer-founders" aria-hidden="true">
    <p><?php for ($i = 0; $i < $repeat; $i++): ?><?php foreach ($founders as $name): ?><span><?= esc($name);?></span> <?php endforeach; ?><?php endfor; ?></p>
</div>
