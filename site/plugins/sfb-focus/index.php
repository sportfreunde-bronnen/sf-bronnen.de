<?php

use Kirby\Image\Focus;

/**
 * Focus point of images
 *
 * The focus point is set in the Panel (open the image, click on the important spot of the preview) and saved in the
 * field "focus" of the image (e.g. "46.6% 46.2%"). The cover image of an article and the photo cards are cropped by
 * the browser (object-fit: cover), so the crop follows the focus point: it always stays inside the visible area.
 * Images without a focus point keep the default position of the stylesheet.
 */
Kirby::plugin('sfb/focus', [
    'fileMethods' => [
        /**
         * Focus point of the image as value for "object-position" (e.g. "46.6% 46.2%"), null if none is set
         *
         * @return string|null
         */
        'focusPosition' => function () {
            $value = trim((string)$this->focus()->value());
            if ($value === '') {
                return null;
            }

            $point = Focus::parse(Focus::normalize($value));
            if (count($point) !== 2) {
                return null;
            }

            $format = function ($fraction) {
                $percent = min(100, max(0, (float)$fraction * 100));
                return rtrim(rtrim(number_format($percent, 1, '.', ''), '0'), '.') . '%';
            };

            return $format($point[0]) . ' ' . $format($point[1]);
        },
        /**
         * Attribute for the img tag which applies the focus point (with leading space), empty if no focus is set
         *
         * @return string
         */
        'focusStyle' => function () {
            $position = $this->focusPosition();
            return $position ? ' style="object-position: ' . $position . '"' : '';
        },
    ],
]);
