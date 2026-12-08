<?php

/**
 * Mega menu of the main navigation
 *
 * The pages below a main navigation entry are shown in columns (snippet navigation-mega), one column per group (a page
 * with subpages, e.g. "Allgemeines" below "Gesamtverein"). Pages without subpages are collected in one column without a
 * heading. The header snippets also need to know how many columns a menu has: a menu with one column is placed right
 * below its entry, wider menus are aligned to the edge of the menu bar.
 */
Kirby::plugin('sfb/navigation', [
    'pageMethods' => [
        /**
         * Columns of the mega menu below this main navigation entry
         *
         * Every column is an array with the keys "title" (heading, null for the column of the pages without subpages),
         * "pages" (the pages of the column) and "wide" (true if the pages are shown in two columns because of their number).
         *
         * @return array<int, array{title: string|null, pages: iterable, wide: bool}>
         */
        'megaMenuColumns' => function (): array {
            // groups with more pages than this are shown in two columns
            $wideFrom = 10;

            $columns = [];
            $plainColumn = null;
            foreach ($this->children()->listed() as $subPage) {
                $groupPages = $subPage->children()->listed();
                if ($groupPages->isNotEmpty()) {
                    if ($subPage->title()->value() === 'Veranstaltungen') {
                        $groupPages = $groupPages->sortBy('datum');
                    }
                    $columns[] = ['title' => $subPage->title()->value(), 'pages' => $groupPages->values(), 'wide' => $groupPages->count() > $wideFrom];
                } else {
                    if ($plainColumn === null) {
                        $plainColumn = count($columns);
                        $columns[] = ['title' => null, 'pages' => [], 'wide' => false];
                    }
                    $columns[$plainColumn]['pages'][] = $subPage;
                }
            }

            return $columns;
        },
        /**
         * Number of columns of the mega menu below this main navigation entry (a wide group counts twice)
         */
        'megaMenuColumnCount' => function (): int {
            return array_sum(array_map(fn ($column) => $column['wide'] ? 2 : 1, $this->megaMenuColumns()));
        },
        /**
         * Whether the mega menu below this main navigation entry has only one column
         */
        'hasCompactMegaMenu' => function (): bool {
            return $this->megaMenuColumnCount() === 1;
        },
    ],
]);
