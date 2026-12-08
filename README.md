# sf-bronnen.de

sourcecode for the website sf-bronnen.de

## Folder structure

|Folder|Description|
|---|---|
|frontend/|frontend stylesheets built with Bootstrap 5, sass (Dart Sass) and postcss/autoprefixer|
|kirby/|kirby CMS|
|content/|page content|


## Instructions
```bash
# 1. Install dependencies
cd ./frontend
npm install

#2 Start dev mode (watching for changes)
cd ./frontend
npm run dev

#3 Or build the stylesheets once (src/sass/*.scss -> public/assets/css/*.css)
cd ./frontend
npm run build
```

The build (`frontend/build.mjs`) needs Node.js 20.19 or newer. Besides the stylesheets it copies the JavaScript of Bootstrap (`bootstrap.bundle.min.js`, including Popper)
to `public/assets/js`, so scripts and styles always have the same version.

### Grid breakpoints

Besides the Bootstrap breakpoints `sm` (576px), `md` (768px), `lg` (992px) and `xl` (1200px) the grid has the additional breakpoint `xxl`.
It can be used like the others (`col-xxl-*`, `d-xxl-*`, `ps-xxl-*`, `media-breakpoint-up(xxl)`, ...).
Both values are configured in `frontend/src/sass/_variables.scss`:

|Variable|Default|Description|
|---|---|---|
|`$breakpointXxl`|`1500px`|viewport width from which the breakpoint `xxl` applies|
|`$containerMaxWidthXxl`|`1300px`|max width of the `.container` from the breakpoint `xxl` on|

Run `npm run build` after a change.

## Header variants (classic / modern)

The header and the main navigation exist in two variants:

- `classic` (default): dark blue header with the crest, light blue navigation bar (`snippets/header.php`, `snippets/navigation.php`)
- `modern`: graphite info bar with the social links and the department, below it a sticky, frosted main bar with the crest, the name and the menu
  (dropdowns as cards, compact bar and shadow while scrolling, own mobile menu with the social links)
  (`snippets/header-modern.php`, `snippets/navigation-modern.php`, `frontend/src/sass/components/_header-modern.scss`)
  The name of the club is set in capitals in solid deep blue (a light "SPORTFREUNDE" followed by a heavier "BRONNEN") with a thin line between the crest and the name.
  The name always stands in one line beside the crest, on every viewport: its font size is fixed from `xl` on, smaller between `lg` and `xl` (the expanded menu needs room)
  and below `lg` it follows the width of the window (`clamp()` with `100vw`), so that it fits beside the crest and the toggler even on a 320px screen.
  Behind the main bar lies a very faint, slanted double stripe in blue (like the one of the main banner, `.mh-header::before`); it sits below the content (`z-index: -1`)
  and does not clip the dropdowns.

Both variants show the crest of the club or, on the pages of the darts department, the crest of the darts department, and both show the social links
(`snippets/social-links.php`). The variant is chosen in the (gitignored) `site/config/config.php`:

```php
// 'classic' (default) or 'modern'
'sfb.header' => 'modern',
```

The nested notation (`'sfb' => ['header' => 'modern']`) is supported as well. For a quick comparison a single request can be switched with
`?header=modern` or `?header=classic` (the query parameter wins over the configuration, it is not kept on further page views).
The Sportvereinszentrum site (own domain) always uses its own header.

### Mega menu

Every main entry with subpages opens a mega menu (both variants) instead of one long list, which was cut off on small windows and devices
(e.g. "Gesamtverein" with 18 entries): the pages of a group (a subpage with subpages of its own, e.g. "Allgemeines", "Mitgliedschaft", "Förderverein", "Veranstaltungen")
form one column with the group name as heading. Subpages without subpages of their own are collected in one column without heading.

- The markup is the snippet `site/snippets/navigation-mega.php`, used by `navigation.php` and `navigation-modern.php`. The columns come from the page methods of the plugin
  `site/plugins/sfb-navigation` (`megaMenuColumns()`, `megaMenuColumnCount()`, `hasCompactMegaMenu()`). The events are sorted by date (field `datum`),
  a group with more than 10 pages takes two columns (`$wideFrom`). A group heading is no link, only the pages below it are. Only listed pages appear in the menu.
- Desktop (modern: from `lg`, classic: from `md`): the panel lies below the menu bar and is as wide as the container, so it lies below every entry of the bar: moving the mouse
  straight down from any entry (also from the far right one, e.g. "Darts") gets into its panel, and all menus with several columns open at the same position and never leave the window.
  The columns are as wide as they need (`--mega-cols`, set by the snippet) and centered in the panel (`.mega-menu-grid` with automatic side margins), so a menu with few columns, e.g. "Darts",
  has the same free space left and right. In the modern header every entry is as high as the bar (the link stays centered),
  so there is no gap between an entry and its panel where the mouse could switch to the panel of a neighbour.
  A menu with only one column (e.g. "Aikido" with the single group "Allgemeines") is a compact menu (`.mega-menu-compact`, the entry gets `.mega-compact`): it is not anchored to the container
  but opens right below its entry, with its left edge aligned to the entry (right edge for the right half of the entries, `.mega-menu-end`), and is at least as wide as the entry.
  The columns wrap into further rows on narrow containers (CSS grid with `auto-fit`). If the window is too low, the content of the panel scrolls (`$megaViewportOffset`).
  The panel closes with a short delay, so it stays open while the mouse crosses the bar on the way to a page of a distant column.
  The modern header opens it on hover and keyboard focus, the classic header on hover from `xl` on and by click below.
- Mobile (below `lg` / `md`): the groups are stacked below each other in the collapsible menu, the group name is a heading (the modern mobile menu scrolls inside the window).
- Styles: layout and sizes in `frontend/src/sass/components/_mega-menu.scss` (variables `$megaColumnMin`, `$megaColumnWidth`, `$megaGap`, mixin `mega-menu-panel`),
  colors and fonts per variant in `_header-modern.scss` (`.mh-menu`) and `_navigation.scss` (`.main-menu`). Run `npm run build` in `frontend/` after a change.

## Founding members in the footer

The footer (`site/snippets/footer.php`) honours the founding members of the club: their names run as a very faint, slightly slanted text block behind the footer content.

- The names are listed in `site/snippets/footer-founders.php` (one list, repeated `$repeat` times so the block fills a footer of any size - a wide and tall footer needs more lines than a narrow one).
  Add or change a name there, no other change is needed.
- The layer is purely decorative: it is hidden from assistive technologies (`aria-hidden`), cannot be selected or clicked (`pointer-events: none`), is not printed and sits below the footer content (`z-index`), so the text and the links stay readable and usable.
- The styles are `.footer-founders` in `frontend/src/sass/components/_footer.scss`. The text color is white with only 3% opacity (`rgba(255, 255, 255, 0.03)`) on the dark blue footer, the block is rotated by 5 degrees and fades out at the left and right edge.
  Make it fainter or stronger with that alpha value. Run `npm run build` in `frontend/` after a change.

## Card slider (news, events and recommendations)

The articles and the events are shown as large photo cards, the text lies on the photo (hover effect with zoom and yellow accent line):

- start page, section "Aktuelles aus dem Verein": the latest articles as slider (`site/snippets/news-slide.php`: area and topic chips, date, headline and teaser)
- start page, section "Kommende Veranstaltungen": the next events (`site/snippets/event-slide.php`: area chip, date badge, headline, short description, date, time and place)
- box "Auch interessant" at the bottom of the article page (the latest articles) and of the event page (the recommended event)
- article overview "Aktuelles" of every area (`site/templates/aktuelles.php`): no slider here, the same article card (`news-slide.php`) lies in the filterable grid (filter by topic).
  The latest article is the wide card above the grid (option `featured`, labelled "Neuester Beitrag"); the cards of the grid show up to two topic chips (option `tagLimit`), the area is not repeated as every article of the page belongs to it.
  The press page keeps its own text cards (`.post-card--press` in `_articles.scss`).

The row itself is the snippet `site/snippets/card-slider.php`, the cards are its slot:

```php
<?php snippet('card-slider', ['label' => 'Kommende Veranstaltungen'], slots: true); ?>
    <?php foreach ($events as $event): ?>
        <div class="card-slider-item"><?php snippet('event-slide', ['event' => $event]); ?></div>
    <?php endforeach; ?>
<?php endsnippet(); ?>
```

- The row is a plain scroll container with scroll snapping (`.card-slider` in `frontend/src/sass/components/_slide-card.scss`), so touch devices and trackpads swipe it natively
  and it still works without JavaScript. Per view: one card with a peek of the next one on small screens, then 2 (from `md`), 3 (from `lg`) and 4 cards (from `xxl`).
- `public/assets/js/card-slider.js` (load it with `snippet('footer', ['scripts' => ['card-slider']])`) reveals the controls below the row (only if the cards do not fit next to each other):
  progress bar, arrow buttons (one card at a time), and adds dragging with the mouse and the arrow keys (row focused).
- The styles apply on the start page, on the article and event page and on the article overview (selector scope at the top of `_slide-card.scss`).
  The filter plugin of the overview clips its grid, so `_slide-card.scss` lets the grid overflow for the shadow and the lift of the cards.
- The filter by area (`public/assets/js/home.js`) works with the news slider: after a filter change the row starts at the first card again (`cards:change` event).
- The button "Alle Beiträge: <area>" below the news slider only shows for an area which has news. For "Alle" and for an area without news (the hint "keine Beiträge" is shown instead) it stays hidden.
- The number of articles is `HomePage::NEWS_LIMIT` (per area as well as in total), the number of events `HomePage::getNextEvents()`.

Run `npm run build` in `frontend/` after a change of the styles.

## Topic filter of the article overviews

The "Aktuelles" overview pages (template `aktuelles`) and the press page (template `press`) filter their grid by topic with the same bar (`site/snippets/news-filter.php`):

- One chip per topic, all texts in uppercase (like the chips on the photo cards), with the number of articles of the topic in a small badge. The first chip "Alles" shows everything.
  The active chip is dark blue with a yellow badge, the hovered chip gets a blue border (the lift only for devices with a mouse). The styles are in `frontend/src/sass/components/_articles.scss` (`.news-filter`, `.article-filter-chip`).
- The numbers come from the server: `AktuellesPage::getTagCounts()` and `PressPage::getTagCounts()` (same topics and order as `getUsedTags()`).
- The chips are buttons with the group name in `data-group`. The page filters its grid with the Shuffle plugin (small script at the end of `templates/aktuelles.php` and `templates/press.php`);
  `public/assets/js/news-filter.js` (loaded via the `scripts` option of the footer) marks the clicked chip as active (`active` class and `aria-pressed`).
  A link with `?tag=<topic>` opens the page with this chip active.
- On small screens (below 768px) the chips are one row to swipe instead of several lines. `news-filter.js` brings the active chip into view and sets `has-more-start` / `has-more-end`, which fade the edges while more chips are hidden.
- The bar is deliberately a `div` and no `<nav>`: `public/assets/js/custom.js` pins every `<nav>` element to the top of the window while scrolling.
- The press page needs the topics of an article without blanks around them (`PressPage::getNewsGroupsAsShuffleArray()` trims them), otherwise a topic after a comma is not found by the filter.

Run `npm run build` in `frontend/` after a change of the styles.

## Slides on the start page

The boxes below the welcome text are the field "Slides" of the start page (`site/blueprints/pages/home.yml`, output in `site/templates/home.php`).

- Every slide has the switch "Aktiv" (field `active`, default on). Only active slides are shown on the start page, so a slide can be switched off temporarily without deleting it.
- Slides saved before the switch existed have no value and count as active. If all slides are inactive, the section is not rendered at all.

## Focus point of images (cover image and photo cards)

The cover image of an article and an event and the photo cards (articles and events, see "Card slider") are cropped by the browser to the available format
(`object-fit: cover`): the cover is limited to 560px height, the cards change their format with the screen width. So that the important part of a photo stays visible
(e.g. the heads on a group photo), the crop follows the focus point of the image:

- The focus point is set in the Panel: open the image (files list of the page), click on the important spot in the preview. It is saved in the field `focus` of the image (e.g. `46.6% 46.2%`).
  The help texts of the fields "Teaser Bild" and "Bilder für Text" (`site/blueprints/pages/bericht.yml`) mention it.
- The plugin `site/plugins/sfb-focus` adds the file methods `focusPosition()` (value for `object-position`) and `focusStyle()` (the ready `style` attribute, empty without a focus point).
  They are used for the cover image in `templates/bericht.php` and `templates/veranstaltung.php` and for the cards in `snippets/news-slide.php` (start page, "Auch interessant", "Aktuelles" overview including the wide card of the latest article) and `snippets/event-slide.php`.
- The focus point always stays inside the visible area, whatever the format is. Images without a focus point keep the default position of the stylesheet (`center 30%`).
- The image is not cropped on the server, so the same file serves every format.

## "Bearbeiten" button on the article page

Whoever is logged in to the Panel sees the button "Bearbeiten" (pencil icon) in the line with date, author and reading time of an article (`site/templates/bericht.php`, styles `.post-meta-edit` in `frontend/src/sass/components/_articles.scss`).
It opens the editing view of exactly this article in the Panel.

- The URL comes from `BerichtPage::getPanelEditUrl()` (`site/models/bericht.php`). It is `null`, i.e. no button is rendered, for visitors who are not logged in,
  for roles without access to the Panel and when the user may not change the article. The last check uses the guards of the page, so the page tree rules of `sfb-roles`
  (hidden or read only pages, see "Role based page permissions") are respected: e.g. the "Darts Redakteur" sees the button on darts articles only.
- The output depends on the login, so the pages cache must not be used for logged in users. It is off by default; if it is ever switched on (`cache.pages.active`),
  add an ignore rule for logged in users (`'ignore' => fn ($page) => kirby()->user() !== null`).

## Event pages ("Veranstaltung")

The detail page of an event (`site/templates/veranstaltung.php`, `frontend/src/sass/components/_veranstaltung.scss`) follows the design of the article page:

- header with back link to the events on the start page (`/#veranstaltungen`), area chip, title and the short description, followed by the event image (position "Über dem Text", default) as cover
  (position "Unter dem Text" shows the image below the text)
- the text next to a card "Kurz und knapp" with date, time, place and the optional download (the card is shown above the text on small screens);
  events which are over show a hint (`VeranstaltungPage::isPast()`)
- the recommendation ("Auch interessant") is shown as photo card in a card slider (`snippets/event-slide.php`, see "Card slider" above, shared with the start page)

Header, cover, text and recommendation share their styles with the article page (`components/_bericht.scss`, selector `.page--veranstaltung`).

## Text pages with content blocks (template "Default Page")

The default template (`site/templates/default.php`, blueprint `site/blueprints/pages/default.yml`) shows the headline, the classic text and the field "Inhalt"
(Kirby blocks) in a white content card, e.g. the page "Sportgelände". The field offers these blocks (blueprints in `site/blueprints/blocks/`, markup in `site/snippets/blocks/`):

|Block|Description|
|---|---|
|Überschrift|section heading (H2 to H4)|
|Text|formatted text with links, bold/italic text and lists|
|Bild|single image with caption, full width or medium sized|
|Text mit Bild|text and image side by side (image left or right), the image is above the text on small screens|
|Galerie|grid of equally sized thumbnails with 2, 3 or 4 columns; the description of the image file is shown as caption in the lightbox|

- The images must be uploaded to the page first (files section of the page), the blocks select them from there.
- A click on an image opens it in the lightbox (Magnific Popup, initialised in `public/assets/js/custom.js`); the images of a gallery can be browsed.
- Pages without blocks look as before: headline, classic text (field "Text (klassisch)") and all images of the page as grid below the text.
  A page with blocks shows the classic text above the blocks and places the images only via the blocks.
- The styles are in `frontend/src/sass/components/_blocks.scss` (run `npm run build` after a change), the image markup shared by the blocks is `snippets/block-image.php`.
- Hidden blocks (eye icon in the Panel) are not rendered.

## Spam protection (Cloudflare Turnstile)

The contact form and the membership certificate form are protected by
[Cloudflare Turnstile](https://developers.cloudflare.com/turnstile/) (plugin `site/plugins/sfb-turnstile`).
The widget is rendered with `snippet('turnstile', ['action' => '...'])`; the token is verified server-side
(siteverify) by the `turnstileGuard` in the controller before the form action runs.

Add the secret key of the widget to the (gitignored) `site/config/config.php`. Until it is set, the protected forms reject every submission.

```php
'sfb.turnstile.secret' => '<secret key from the Cloudflare dashboard>',
// optional, defaults to ['sf-bronnen.de', 'www.sf-bronnen.de', 'sf-bronnen.de.test']
// for local development add 'localhost' here, never in the production config:
// 'sfb.turnstile.hostnames' => ['localhost'],
```

The same options can also be written as nested array (`'sfb' => ['turnstile' => ['secret' => '...', 'hostnames' => [...]]]`);
the guard reads both notations. The public site key is `sfb.turnstile.sitekey` (default is set in the plugin).

## Contact form and its recipients ("Kontakt")

The contact form (`site/templates/contact.php`, `site/controllers/contact.php`, action `PhpMailerAction` in `site/plugins/uniform-actions`) sends the message
to a contact person which the visitor chooses in a select box. The contact persons are maintained in the Panel (page "Kontakt", structure field "Ansprechpartner").

The form can not be misused as mail relay (sending e-mails to arbitrary addresses by manipulating the HTML):

- The HTML contains no e-mail addresses. Every contact person gets an opaque id (16 hex characters, derived from name, task and address), the select box submits only this id.
- The server looks the id up again in the contact persons of the page (`ContactRecipients` in `site/plugins/sfb-contact`) and passes the resulting whitelist (id => address) to the action as option `recipients`.
  The action only accepts ids of that whitelist. Every other value (a foreign address, an address of a contact person in plain text, an array, ...) is rejected with an error message and nothing is sent.
  Without the option `recipients` the action fails, so a forgotten whitelist never opens the form.
- Contact persons without a valid e-mail address are not offered. `?rec=<shortcut>` (field "Kürzel" in the Panel) still preselects a contact person, e.g. `?rec=svz`.
- The id changes if name, task or address of a contact person are edited in the Panel. A form which was opened before the change is rejected with the hint to reload the page.

The other forms (membership, partnership, youth registration, SVZ) do not contain a recipient at all, they use the addresses from the `config.php`, see the sections below.

## Sportvereinszentrum (SVZ) on its own subdomain

The page "Sportvereinszentrum" (`gesamtverein/allgemeines/svz`) is served on its own subdomain
(production: `vermietung.sf-bronnen.de`, local: `vermietung.sf-bronnen.de.test`) by the plugin `site/plugins/sfb-svz`.
The subdomain must point to the same document root (`public/`) as the main domain, no further webserver configuration is needed.

- `svz.<domain>/` renders the SVZ page with an own header (no main navigation of the club site, with a link back to the club site); the footer stays.
- `<domain>/gesamtverein/allgemeines/svz` (and its subpages) is redirected permanently to the subdomain, every link to the page (navigation, footer, ...) points to the subdomain.
- `svz.<domain>/anfrage` is the own contact form of the SVZ (subpage `anfrage` of the SVZ page, see below); the old URL `<domain>/gesamtverein/allgemeines/svz/anfrage` is redirected to it.
- `svz.<domain>/grundriss` is the floor plan sketch of the SVZ (subpage `grundriss`, see below); the old URL `<domain>/gesamtverein/allgemeines/svz/grundriss` is redirected to it.
- `svz.<domain>/downloads` is the download page of the SVZ (subpage `downloads`, see below); the old URL `<domain>/gesamtverein/allgemeines/svz/downloads` is redirected to it.
- Every other path on the subdomain is redirected to the same path on the main domain, links in the SVZ site which leave the SVZ site (footer, ...) point to the main domain.
- Every page of the SVZ site (start page, `/anfrage`, further subpages) carries `<link rel="canonical">` pointing to its URL on the subdomain (without query string), see `SvzDomain::canonicalUrl()` and `site/snippets/header.php`. Other pages and requests to any other host get no canonical tag.
- Requests to any other host (e.g. `localhost:1949`) behave as before.

The domain is configurable in the (gitignored) `site/config/config.php`:

```php
// host of the SVZ site (without scheme and port), default: 'vermietung.sf-bronnen.de'
// empty = own domain disabled, the page is served below the main domain as usual
'sfb.svz.host' => 'vermietung.sf-bronnen.de.test',
// optional, URL of the main site, default: the SVZ host without its first label (vermietung.sf-bronnen.de -> sf-bronnen.de)
// 'sfb.svz.mainUrl' => 'https://www.sf-bronnen.de',
// optional, id of the SVZ page, default: 'gesamtverein/allgemeines/svz'
// 'sfb.svz.page' => 'gesamtverein/allgemeines/svz',
// recipient of the requests of the SVZ contact form, as long as it is empty the form rejects every submission:
// one address, several addresses separated by comma or a list (all recipients get the same e-mail and see each other in the "To" field)
'sfb.svz.recipient' => 'svz@example.com',
// 'sfb.svz.recipient' => 'svz@example.com, kasse@example.com',
// optional, blind copy (BCC) of every request: one address, several addresses separated by comma or a list
// 'sfb.svz.bcc' => 'archiv@example.com, vorstand@example.com',
```

The nested notation (`'sfb' => ['svz' => ['host' => '...', 'recipient' => '...', 'bcc' => '...']]`) is supported as well.

### SVZ contact form

The form (`site/templates/svz/svzcontact.php`, `site/controllers/svzcontact.php`) asks for first name, last name, e-mail, phone, message
and additionally for the date, the package (room or beverage package), the room (small dining room or hall, see `SvzPage::ROOMS`), active member (yes/no) and service staff (yes/no).
The request is mailed to `sfb.svz.recipient` (action `SvzMailAction` in `site/plugins/uniform-actions`) using the SMTP account of the main contact form.
The form is protected by Cloudflare Turnstile (action `svz-contact`); the SVZ host is accepted as Turnstile hostname automatically.

A click on a day of the availability calendar shows the button "Den xx.xx.xxxx direkt anfragen" below the calendar, which opens the form
with the date preselected (`/anfrage?datum=YYYY-MM-DD`). Texts of the form page are editable in the panel (page "Anfrage" below the SVZ page).

### SVZ floor plan sketch

The subpage `grundriss` (template `svzplan`, linked in the "Infos" section of the SVZ page) shows a simplified floor plan of the SVZ as an inline SVG
with the dimensions (width x depth) and areas of the rooms which are relevant for guests, plus a table of all rooms.
The sketch also shows the doors between dining room and kitchen, and kitchen and storage room (`SvzFloorplan::doors()`),
and the movable partition wall between gym and dining room as a dashed wall (`SvzFloorplan::movableWall()`).
There is no wall between garderobe and dining room, they are one open area (only the colors change, see `joints` of both rooms in `SvzFloorplan::rooms()`).
The counter in the dining room (`SvzFloorplan::counter()`: U-shaped counter at the north side with block, connecting piece and cabinet, L-shaped bar with rounded corner, one more cabinet) is drawn with its 11 bar stools as circles (`SvzFloorplan::stools()`).
The data (rooms, doors, coordinates in meters, areas) comes from the building plan `data/svz-plan.pdf` and is maintained in `site/plugins/sfb-svz/src/SvzFloorplan.php`;
the drawing is done by the snippet `site/snippets/svz/floorplan.php`, the styles are part of `frontend/src/sass/svz.scss` (`.svz-plan`).
Texts of the page are editable in the panel (page "Raumskizze" below the SVZ page). If the page is deleted, the link in the "Infos" section disappears.

### SVZ downloads

The subpage `downloads` (template `svzdownloads`, `site/templates/svz/svzdownloads.php`) offers the documents of the SVZ (usage contract, price list, house rules, catering checklist, flyer)
as download. The button "Nutzungsvertrag & Preisliste" of the SVZ page and the link in the price notes lead to it (`SvzDomain::downloadsUrl()`, falls back to the downloads of the club if the page does not exist).
The page works like the download page of the club (template `downloads`): the files are stored as files of the page and grouped in categories (structure field "Dateien" in the panel, page "Downloads" below the SVZ page);
the categories are rendered by the snippet `site/snippets/download-groups.php`, which is shared by both templates. The documents of the SVZ are therefore no longer listed on the downloads page of the club ("Gesamtverein -> Downloads").

### SVZ start page: sections as bands

The sections of the start page (`site/templates/svz/svz.php` and the snippets `site/snippets/svz/info.php`, `prices.php`, `faq.php`) are "bands": full-width stripes with a tinted background,
the content stays centered in a `.container` inside the band (`frontend/src/sass/svz.scss`, selector `.svz-band`). Hero and the closing call to action are the dark bands, in between the tint alternates:

|Modifier|Background|Used for|
|---|---|---|
|`.svz-band--white`|white|views and gallery, quotes, prices|
|`.svz-band--mist`|very light blue (`$svzBandMist`)|intro and features, availability, FAQs|
|`.svz-band--pale`|light blue (`$svzBandPale`)|floor plan and facts|

A band is only rendered if there is content for it (e.g. no quotes, no band). To add a section wrap it like this and choose a tint which differs from its neighbours (cards inside tinted bands stay white):

```php
<div class="svz-band svz-band--mist">
    <div class="container">
        ...
    </div>
</div>
```

The first and last element of a band lose their outer margin, the spacing to the edge is set by the padding of the band. Run `npm run build` in `frontend/` after a change of the styles.

## Digital membership application ("Mitglied werden")

The page "Mitglied werden" (`gesamtverein/mitglieder/mitglied-werden`, template `membership`) offers the membership application as an online form
(`site/templates/membership.php`, `site/controllers/membership.php`, `public/assets/js/membership.js`, `frontend/src/sass/membership.scss`).
After the submission the PDF form `data/beitrittserklarung_stand_03.2026.pdf` (Beitrittserklärung und Vollmacht) is filled in automatically and sent
as attachment, together with a short summary of the data, to the e-mail address of the membership administration. The mail is sent with the SMTP account
of the main contact form (action `MembershipMailAction`), the applicant is set as reply-to address. The form is protected by Cloudflare Turnstile
(action `membership`), see above.

The recipient is configurable in the (gitignored) `site/config/config.php`, as long as it is empty the form rejects every submission:

```php
// e-mail address of the membership administration which receives the applications:
// one address, several addresses separated by comma or a list (all recipients get the same e-mail and see each other in the "To" field)
'sfb.membership.recipient' => 'mitglieder@example.com',
// 'sfb.membership.recipient' => 'mitglieder@example.com, kasse@example.com',
// optional, blind copy (BCC) of every application: one address, several addresses separated by comma or a list
// 'sfb.membership.bcc' => 'archiv@example.com, vorstand@example.com',
// optional, path of the PDF form, default: data/beitrittserklarung_stand_03.2026.pdf in the project folder
// 'sfb.membership.template' => '/path/to/beitrittserklaerung.pdf',
```

The nested notation (`'sfb' => ['membership' => ['recipient' => '...', 'bcc' => '...']]`) is supported as well.

What is filled in:

- personal data (name, address, date of entry (default: today), date of birth, e-mail, phone), the groups / the passive membership and the fee class are entered or checked in the form
- additional family members (only for the fee class "Familienbeitrag", up to 10 with name, date of birth and group) are written into the line "weitere Familienmitglieder" as far as they fit; all of them are listed on an appendix page (page 4)
- the SEPA direct debit mandate (IBAN with checksum validation, BIC, bank, account holder)
- place and date (place from the form, today's date) and the signatures: they are generated from the entered names with a handwriting font
  (signature of the member on the data protection page, signature of the account holder on the SEPA mandate)

The PDF has no form fields, therefore the texts are written at fixed positions on top of the original pages (`site/plugins/sfb-membership/src/MembershipPdf.php`).
**If the PDF form is replaced by a new version, the coordinates in `MembershipPdf` and the groups / fee classes in `MembershipApplication` have to be adapted.**
The groups (with their group numbers) are defined in `MembershipApplication::DEPARTMENTS`.
In the form every department is a card with selectable tiles (`site/templates/membership.php`): the title of a group is split into name, label and trainer
(`(Kurs) Zumba | Edith Zagst` -> "Zumba", label "Kurs", trainer "Edith Zagst"), the icon of a department (Font Awesome) is set in `$departmentIcons` of the template
and a department with more than four groups is shown as wide card. The cards are highlighted and show the number of the selected groups with `public/assets/js/membership.js`.
The fee classes (`MembershipApplication::FEE_CLASSES`) are shown as cards in the same style, but as radio buttons (round indicator): exactly one fee class can be chosen.
Icon (`$feeIcons`) and short description (`$feeDescriptions`) of a fee class are set in the template; a fee class without an entry gets the default icon and no description.

The sections of the form (personal data, groups, fee class, family members, bank details, privacy) are numbered boxes that can be collapsed and expanded:

- The numbers are a CSS counter (`counter-reset` on `.membership-form`, `counter-increment` on `.membership-section`), so a section which is not displayed (family members without the fee class "Familienbeitrag") is skipped automatically.
- By default only the first box is open, the others are rendered collapsed by the template (`$openAll`). After a failed submission (any error) all boxes are open; the same happens in the browser if a required field in a collapsed box is empty.
- Every box except the last one ("Datenschutz") ends with a button "Weiter zu ..." (`$sectionNext`): `membership.js` closes the current box, opens the next visible one and scrolls to it. There is no "Zurück" button, the user opens a previous box with its heading.
- The box "Datenschutz" cannot be collapsed (`$sectionHead('Datenschutz', null)`), it is always open.
- Without JavaScript all boxes are shown (`<noscript>` style in the template) and the "Weiter zu ..." buttons are hidden.

The PDF is created with [FPDI](https://github.com/Setasign/FPDI) and [TCPDF](https://tcpdf.org) (`composer install`). The signature font
"Herr Von Muellerhoff" (SIL Open Font License, see `site/plugins/sfb-membership/fonts/OFL.txt`) is converted to the TCPDF font format
(`TCPDF_FONTS::addTTFfont`), the converted files are part of the repository. The IBAN is only partly readable in the e-mail (it is complete in the PDF).
The texts of the page are editable in the panel (page "Mitglied werden" below "Mitglieder").

## Partnership request of the Förderverein ("Partnerschaft")

The page "Partnerschaft" (`gesamtverein/foerderverein/partnerschaft`, template `partnership`) replaces the PDF form "Vordruck Werbemöglichkeiten
Förderverein Sportfreunde Bronnen e.V." (`site/templates/partnership.php`, `site/controllers/partnership.php`, `frontend/src/sass/partnership.scss`).
Companies and private persons choose the offers they are interested in (Bandenwerbung, Bannerwerbung, Pflegepatenschaft, Spende, ...), enter company, contact person,
address, phone and e-mail and confirm the data protection consent (replaces "Datum, Unterschrift", the date of the request is added automatically).
The request is sent as e-mail (summary of all data, the sender is set as reply-to address) to the Förderverein. The mail is sent with the SMTP account of the
main contact form (action `PartnershipMailAction`, plugin `site/plugins/sfb-partnership`). The form is protected by Cloudflare Turnstile (action `partnership`), see above.
The design is shared with the membership application (`membership.css`), `partnership.css` only adds the list of the offers.

The recipient is configurable in the (gitignored) `site/config/config.php`, as long as it is empty the form rejects every submission:

```php
// e-mail address which receives the partnership requests:
// one address, several addresses separated by comma or a list (all recipients get the same e-mail and see each other in the "To" field)
'sfb.partnership.recipient' => 'foerderverein@example.com',
// 'sfb.partnership.recipient' => 'foerderverein@example.com, vorstand@example.com',
// optional, blind copy (BCC) of every request: one address, several addresses separated by comma or a list
// 'sfb.partnership.bcc' => 'archiv@example.com, vorstand@example.com',
```

The nested notation (`'sfb' => ['partnership' => ['recipient' => '...', 'bcc' => '...']]`) is supported as well.

The offers are defined in `PartnershipRequest::INTERESTS` (plugin `sfb-partnership`). **If the offers of the Förderverein change, this list has to be adapted.**
The texts of the page and the contact person are editable in the panel (page "Partnerschaft" below "Förderverein").

## Registration of young football players ("Anmeldung")

The page "Anmeldung" (`fussball/jugend/anmeldung`, template `youthregistration`) below "Fußball > Jugend" is the registration form for interested young football players or their parents
(`site/templates/youthregistration.php`, `site/controllers/youthregistration.php`, `frontend/src/sass/youth.scss`). They enter the name of the child, the year of birth (a selection, see below),
e-mail address and phone number, can add optional questions or remarks (text field `nachricht`, marked as "optional", at most 5000 characters) and confirm the data protection consent.
The registration is sent as e-mail (summary of all data plus the probable age group, e.g. "D-Junioren", and the questions/remarks if there are any; the parents are set as reply-to address)
to the youth leaders, who get in touch with the parents and bring the child together with the trainers. The mail is sent with the SMTP account of the main contact form
(action `YouthRegistrationMailAction`, plugin `site/plugins/sfb-youth`). The form is protected by Cloudflare Turnstile (action `youth-registration`), a honeypot field and the CSRF token, see above.

The recipient is configurable in the (gitignored) `site/config/config.php`, as long as it is empty the form rejects every submission:

```php
// e-mail address of the youth leaders which receives the registrations:
// one address, several addresses separated by comma or a list (all recipients get the same e-mail and see each other in the "To" field)
'sfb.youth.recipient' => 'jugendleiter@example.com',
// 'sfb.youth.recipient' => 'jugendleiter@example.com, jugendleiter2@example.com',
// optional, blind copy (BCC) of every registration: one address, several addresses separated by comma or a list
// 'sfb.youth.bcc' => 'archiv@example.com, vorstand@example.com',
```

The nested notation (`'sfb' => ['youth' => ['recipient' => '...', 'bcc' => '...']]`) is supported as well.

- The years of birth which can be chosen are the ages 3 to 18 within the current season, a season starts in July (`YouthRegistration::birthYears()`, `MIN_AGE` / `MAX_AGE`), so the oldest year of the A-Junioren stays selectable until the end of the season.
  The probable age group in the e-mail is derived from the year of birth (`YouthRegistration::AGE_GROUPS`, same groups as on the page "Jugend > Informationen"). **If the age groups of the youth football change, this list has to be adapted.**
- The illustrations (SVG: scene on top of the page, the three steps "Anmelden / Wir melden uns / Ab aufs Feld", football for the headings, goal for the confirmation) are in `public/assets/images/youth/`.
  The design of the form is shared with the membership application (`membership.css`), `youth.css` only adds the illustrations. Run `npm run build` in `frontend/` after a change of the styles.
- The texts of the page and the contact persons (the youth leaders) are editable in the panel (page "Anmeldung" below "Jugend").

## Fee calculator ("Beitragsrechner")

The page "Beiträge" (`gesamtverein/allgemeines/beitraege`, template `beitraege`) shows a calculator below the fee cards where interested people can calculate their annual fee
(`site/templates/beitraege.php`, `site/models/beitraege.php`, `public/assets/js/fee-calculator.js`, `frontend/src/sass/fee-calculator.scss`).
The calculator is a progressive enhancement: it is hidden until the script runs.

The amounts are not hard-coded: `BeitraegePage::calculator()` reads them from the structure field "Beiträge" of the page (panel), so a change of the fees is picked up automatically.
The rows of the structure field are assigned to the fee classes by a part of their name (`jugend`, `erwachsen`, `famil`, `passiv`, case-insensitive, see `BeitraegePage::FEE_CLASSES`).
If a row is missing, the calculator is not shown.

Calculation (per year):

- Jugendlich / Erwachsen: base fee + the fees of the chosen departments (several departments can be chosen)
- Familie: base fee once per family (pF) + the department fees per head (pK) for every family member, each member (including the main person) chooses his or her own departments, up to 11 members
- Passiv: base fee only, a passive member cannot choose a department
- Aikido is included in the total, with a note that it is collected by a separate direct debit mandate (`BeitraegePage::DEPARTMENTS`, `separate`)
- A department is only offered if its fee in the fee class is greater than zero

## External menu links ("Externer Link")

A menu entry can point to an external page, e.g. "Spielbetrieb" > "Erste Mannschaft" of the darts department opens `https://www.dvos.de/liga.php?a_liga=53`.
In the panel create a subpage with the template "Externer Link" (`site/blueprints/pages/link.yml`) and enter the target in the field "Link-Ziel";
the toggle "In neuem Tab öffnen" (default: yes) adds `target="_blank" rel="noopener"` to the menu entry. The page has to be "listed" to appear in the menu.

`LinkPage::url()` (`site/models/link.php`) returns the external target, so the main navigation (`site/snippets/navigation.php`, `site/snippets/navigation-modern.php`)
and the footer link directly to the external page. The template (`site/templates/link.php`) is only a fallback: it redirects if the internal URL of the page is called directly.
A link page which has subpages of its own is shown as group heading (like "Allgemeines"), not as link.

## Player statistics of the darts department ("Spielerstatistik")

The page "Darts" > "Spielbetrieb" > "Spielerstatistik" (`content/6_darts/3_spielbetrieb/2_spielerstatistik`, template "Spielerstatistik", `site/blueprints/pages/spielerstatistik.yml`)
shows the statistics of the players of "Liga" and "Pokal": the best players as cards (most points, wins, best quote, 180s, highest high finish) and a table with all values
(points, games, wins, quote, single / double / team game, 180s, high finishes, short games). Click a player row or its plus button to expand the individual statistics: results by score, recent form, home / away record, legs, short games, high finishes and match details. The style is in `frontend/src/sass/spielerstatistik.scss` (`public/assets/css/spielerstatistik.css`).

Each individual panel shows the date of the last successful fetch (`Stand: TT.MM.JJJJ`).

The data only exists as HTML on the website of the DVOS (Dartverband Oberschwaben), so it is requested in the background (plugin `site/plugins/sfb-dvos`):

- `POST https://www.dvos.de/ligaauswertung.php?seite=0` with `input[2]=<id of the club>`, the id of the Sportfreunde Bronnen is `71` (field "Verein beim DVOS" of the page)
- The linked player pages (`GET https://www.dvos.de/ligaauswertung.php?id_s=<id>`) are fetched in parallel with a bounded concurrency; `DvosPlayerDetailsParser` prepares the additional statistics and match list.
- `DvosPlayerStatisticsParser` turns the "div tables" of the page into an array (the DVOS sends every table in three widths, only the widest one with all columns is used)
- `DvosPlayerStatistics::forClub()` caches the prepared club and player data **for 12 hours** with the Kirby cache `sfb.dvos.playerstatistics` (stored as JSON in `storage/cache`). The previous complete data is kept as an unexpired fallback and is only replaced after the club table passes its structural checks.
  The cache is activated by the plugin itself, nothing has to be added to the (gitignored) `config.php`
- If the DVOS cannot be reached or its page changes unexpectedly, the last good data is kept and the DVOS is requested again after 10 minutes only. Player details are validated separately; failed or incomplete detail pages leave their previous data and fetch date in place.
  Without any data the page shows a note with a link to the DVOS

Options (all optional, in the `config.php`):

```php
'sfb.dvos.cacheMinutes' => 12 * 60,                // lifetime of the prepared statistics
'sfb.dvos.timeout' => 10,                          // seconds until a request to the DVOS is aborted
'sfb.dvos.playerConcurrency' => 4,                  // maximum number of player pages fetched in parallel
'sfb.dvos.cache.playerstatistics' => false,        // switch the cache off, e.g. while developing
```

To refresh the data immediately delete the folder `storage/cache/<host>/sfb/dvos` (the folder name depends on the host name).

## Web app (save the website on the phone)

The website can be saved on the home screen of a phone and then opens like an app (without the address bar of the browser).

|File|Description|
|---|---|
|`public/manifest.webmanifest`|web app manifest: name ("Sportfreunde Bronnen"), short name under the icon ("SFB"), start page, colors and icons|
|`public/sw.js`|service worker: shows `public/offline.html` if a page cannot be loaded without internet connection. Pages and files are **not** cached, so visitors never see outdated content|
|`public/offline.html`|small, self-contained page for the offline case|
|`public/assets/js/pwa.js`|registers the service worker (included in `snippets/header.php`)|
|`public/assets/images/sfb/icons/`|app icons (192 px, 512 px, maskable 512 px for round Android masks, `apple-touch-icon.png` for iOS)|
|`design/app-icons/`|sources of the icons (`src/*.svg`) and the script to export them|

The manifest, the theme color and the icons are linked in the `<head>` of `snippets/header.php`. The service worker has to stay in the root directory (`/sw.js`), otherwise it cannot control the pages of the site.
The web app needs HTTPS (or `localhost`), `docker/site.conf` delivers `/sw.js` with `Cache-Control: no-cache`, so a new version is picked up quickly.

### Install on the phone

- **Android (Chrome)**: menu (three dots) -> "App installieren" / "Zum Startbildschirm hinzufügen"
- **iPhone / iPad (Safari)**: share button -> "Zum Home-Bildschirm"

### Change name, colors or icons

- Name, short name and colors: `public/manifest.webmanifest` (`theme_color` is also set in `snippets/header.php` and `public/offline.html`). Browsers load a changed manifest again after a while, a saved app may have to be removed and added again.
- Icons: change `design/app-icons/src/icon.svg` / `icon-maskable.svg` (or the crest `public/assets/images/sfb/logo.svg`) and export the PNG files again
  (Node.js 20 or newer and Google Chrome / Chromium needed, no npm packages):

```bash
node design/app-icons/build.mjs
```

- Offline page or precached files: after a change of `public/offline.html` increase `VERSION` in `public/sw.js`, so the old cache is replaced.

## Role based page permissions ("Seitenrechte")

Kirby only knows page permissions (`access`, `list`, `read`, `update`, ...) per user role **and page template**, they are never page specific and are not inherited by subpages.
The plugin `site/plugins/sfb-roles` adds rules per page tree: admins decide in the panel which pages (including **all** their subpages, also those created later) are restricted for a role.
Everything else keeps the permissions of the role blueprint. The public website is not affected, pages stay visible for visitors.

### Setup

1. Create a role as blueprint `site/blueprints/users/<role>.yml`. The role "Redakteur" (`site/blueprints/users/editor.yml`) is an example: panel access without system, users and languages.
   The page permissions of the role (`pages`, `files`) stay in the role blueprint, the plugin only restricts them for the selected pages.
2. Open the site page of the panel and the tab "Seitenrechte". Every rule consists of a **role**, a **level** and the **pages** (multiple selection). The rules are stored in `content/site.txt` (field `rolePermissions`, pages are referenced by UUID),
   so they stay valid if a page is renamed or moved. Only admins can change them (`options.update` in `site/blueprints/site.yml`).

| Level | Effect for the role |
|-------|---------------------|
| Nur ansehen (`readonly`) | The page is visible, but cannot be changed: edit, title, slug, status, template, sort, duplicate, move, delete and creating subpages are rejected by the server. The same applies to the files of the page (upload, replace, rename, edit, sort, delete). Other pages cannot be moved below it. In the panel the form and the actions are disabled. |
| Ausblenden (`hidden`) | The page is invisible in the panel (page tree, lists, search, page picker) and cannot be opened by its panel URL ("not found"), neither can its files. |

If a page is affected by several rules the stricter level wins (Ausblenden before Nur ansehen). Rules for deleted pages, unknown roles or invalid levels are ignored.
The admin is never restricted, neither are visitors who are not logged in.

### How it works

- `RoleAwarePage` (`site/plugins/sfb-roles/src/RoleAwarePage.php`) is the base class of all page models (registered as `default` model, the models in `site/models` extend it).
  It overrides `isAccessible()` and `isListable()` (level "hidden") and returns `RolePagePermissions` as `permissions()` (level "readonly", all write actions are denied).
- `RolePageAccess` resolves the rules once per request and role (page IDs of the selected pages) and decides by the ID prefix, so subpages are covered without any further configuration.
- Kirby has no file models: the hooks `file.*:before` (create, replace, update, delete, changeName, changeSort, changeTemplate) and `page.move:before` in `site/plugins/sfb-roles/index.php` cover the files and moving pages.

### Limits

- No exceptions inside a restricted tree: a subpage below a read only page cannot be made editable again.
- Rights for users, system and languages stay in the role blueprint.
- The home and error page can be hidden as well. This is possible, but the role then cannot reach them in the panel.
- Kirby 6 is going to remove the page permission `read`. The plugin does not use it, it overrides `isAccessible()` and `isListable()`. After an update to Kirby 6 please check these overrides and the hooks.
