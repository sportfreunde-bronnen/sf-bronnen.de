<?php

/**
 * Class PressPage
 *
 * @author Magnus Buk <MagnusBuk@gmx.de>
 */
class PressPage extends RoleAwarePage
{
    /**
     * Get all used tags for the page
     *
     * @return array
     */
    public function getUsedTags()
    {
        $tags = $this->articles()->toStructure()->pluck('tags', ',', true);
        asort($tags);
        return $tags;
    }

    /**
     * Get all used tags for the page with the number of articles of each tag (for the filter of the overview)
     *
     * @return int[] number of articles by tag, in the order of getUsedTags()
     */
    public function getTagCounts()
    {
        $articles = $this->articles()->toStructure();
        $counts = [];
        foreach ($this->getUsedTags() as $tag) {
            $counts[trim($tag)] = $articles->filterBy('tags', trim($tag), ',')->count();
        }
        return $counts;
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

    public function isInitialFiltering()
    {
        return !is_null(get('tag', null));
    }

    public function getNewsGroupsAsShuffleArray($structure)
    {
        $tags = $structure->tags();
        $tags = array_map('trim', explode(',', $tags));
        return sprintf('["all","%s"]', implode('","', $tags));
    }
}