<?php

/**
 * Class BerichtPage
 *
 * @author Magnus Buk <MagnusBuk@gmx.de>
 */
class AktuellesPage extends RoleAwarePage
{
    /**
     * Get all used tags for the page
     *
     * @return array
     */
    public function getUsedTags()
    {
        $tags = $this->children()->listed()->pluck('tags', ',', true);
        $tags = array_diff($tags, BerichtPage::AREA_TAGS);
        asort($tags);
        return $tags;
    }

    /**
     * Get all used tags for the page with the number of articles of each tag (for the filter of the overview)
     *
     * @return int[] number of articles by tag, the tag with the most articles first (same count: alphabetically)
     */
    public function getTagCounts()
    {
        $articles = $this->children()->listed();
        $counts = [];
        foreach ($this->getUsedTags() as $tag) {
            $counts[trim($tag)] = $articles->filterBy('tags', trim($tag), ',')->count();
        }
        uksort($counts, function ($a, $b) use ($counts) {
            return $counts[$b] <=> $counts[$a] ?: strnatcasecmp($a, $b);
        });
        return $counts;
    }

    /**
     * Returns all visible articles for the article overview
     *
     * @return \Kirby\Cms\Collection
     */
    public function getArticles()
    {
        return $this->children()
            ->listed()
            ->sortBy('datum', 'desc');
    }

    public function isInitialFiltering()
    {
        return !is_null(get('tag', null));
    }

    /**
     * Returns the active tag group
     */
    public function getActiveTagGroup()
    {
        if ($this->isInitialFiltering()) {
            return get('tag');
        }
        return 'all';
    }
}