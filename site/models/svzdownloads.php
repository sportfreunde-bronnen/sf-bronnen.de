<?php

/**
 * Class SvzdownloadsPage
 *
 * Downloads of the "Sportvereinszentrum" (SVZ: usage contract, price list, house rules, ...), a subpage of the SVZ page.
 * On the SVZ (sub)domain the page is available as short URL (vermietung.sf-bronnen.de/downloads), see plugin sfb-svz.
 *
 * @author Magnus Buk <MagnusBuk@gmx.de>
 */
class SvzdownloadsPage extends DownloadsPage
{
    public function url($options = null): string
    {
        if ($options === null && SvzDomain::enabled() && $this->id() === SvzDomain::downloadsPageId()) {
            return SvzDomain::url(SvzDomain::DOWNLOADS_SLUG);
        }

        return parent::url($options);
    }
}
