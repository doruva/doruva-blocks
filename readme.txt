=== Doruva Blocks ===
Contributors: doruva
Tags: blocks, hero, portfolio, magazine, agency
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.12.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Server-rendered design blocks for agency sites. Content is edited in the block sidebar, so a block never shows "unexpected content" in the editor.

== Description ==

Doruva Blocks adds sixty-eight server-rendered design blocks for agency sites. WordPress stores only each block's settings and renders the HTML on the server, so the design can change later without touching saved content and the editor never shows "unexpected or invalid content".

= Blocks by kind of site =

* **Corporate:** hero, logo wall, animated statistics, tabs, testimonials, case study cards, process and timeline, engagement models, team, key facts, location card, section transitions.
* **Clinic:** doctors, departments, opening hours (marks today), package comparison.
* **Furniture and products:** product cards, finish swatches, dimension sheet, lookbook hotspots.
* **Engineering:** data sheet, project grid, certifications, safety statistics, jobs, office map.
* **Magazine and blog:** story grid, issue contents, sidenote, author cards, issue covers, newsletter, now list, reading list, year archive, photo diary.
* **Agency and architecture:** work grid, kinetic heading, text marquee, still reel, credits, awards, project index, drawing viewer, material palette, project data.
* **Restaurant and fashion:** menu with allergens, reservations, events, lookbook viewer, size guide, traceability panel, stockists.
* **Software:** product tour, price table with a monthly / yearly switch, feature comparison, integrations, changelog, status strip, request form.
* **Photography:** series viewer with a full-screen viewer and a contact-sheet view, contact sheet, print editions.
* **Content creators:** link in bio, a reels rail of muted vertical clips (hover or a visible play / pause button; nothing plays by itself with reduced motion), a feed grid with a lightbox, discount codes with a copy button, and media-kit figures with audience bars.

Forms (requests, reservations, briefs) write a WhatsApp message or an email that the visitor sends; nothing is stored by the site. Social icons are generic drawings, not platform logos.

= Design, motion and accessibility =

Colours, fonts and spacing come from your theme's presets with neutral fallbacks. Only `transform` and `opacity` are animated, content is never hidden while waiting for a script, and reduced motion removes all motion. The script and stylesheet load only on pages that use a block.

= Privacy =

Doruva Blocks makes no external requests, sets no cookies and stores no visitor data. Authors can use a media-library image as their profile photo.

== Installation ==

1. Upload the `doruva-blocks` folder to `/wp-content/plugins/`, or install it from Plugins → Add New.
2. Activate the plugin.
3. In the block editor, open the inserter and choose the **Doruva** category.

== Frequently Asked Questions ==

= Why are the blocks edited in the sidebar? =

Because the HTML is rendered on the server from the block settings. This keeps saved content small and valid forever, even when the design changes in a later version. The Hero block keeps its heading, text and buttons as normal inner blocks you edit in place.

= Can I use my own SVG logos? =

Yes. Paste an SVG into the Logo wall settings. Use `fill="currentColor"` so the logo takes the wall's tone. Scripts, event handlers and external references are removed.

= Does it work without Doruva Thema? =

Yes. The blocks read standard theme presets. Doruva Thema adds matching section styles, transitions and style variations.

= Will the counters show 0 if JavaScript fails? =

No. The final value is in the HTML. Counting only starts just before a figure scrolls into view.

== Screenshots ==

1. Hero with key-figures card.
2. Logo wall and key figures on a dark section.
3. Tabs, process and case study cards.
4. Editing a block in the sidebar.

== Changelog ==

= 1.12.2 =
* Security: a user can only choose an avatar image they may edit (their own uploads) or one attached to published content. The avatar that is already set is kept when a profile is saved.
* Tested up to WordPress 7.2.

= 1.12.1 =
* Improvement: horizontal video rails (Reels block) now have previous / next buttons and a progress line instead of a browser scrollbar. Touch, trackpad and keyboard scrolling still work; without JavaScript the scrollbar stays.

= 1.12.0 =
* Five new blocks for content creators: Link in bio (photo, handle, figures, big link buttons, generic social icons), Reels rail (muted 9:16 clips with posters, hover or button playback with a visible pause, posters only with reduced motion unless the visitor presses play, links to the video without JavaScript), Feed grid (square grid with a hover overlay and a native-dialog lightbox), Discount codes (code as text plus a copy button with a selection fallback) and Media kit figures (platform cards and audience bars).
* Editor: a video picker for block settings; new generic glyph icons.
* Readme description shortened to stay within the wp.org display limit.
* Turkish translation updated (PHP and JavaScript).

= 1.11.0 =
* Three new blocks for photographers: Series viewer (sequence or strip, CSS contact-sheet switch, full-screen viewer with keyboard navigation), Contact sheet (grease-pencil marks with a legend) and Print editions (size, edition, price and availability table with WhatsApp or email enquiries).
* Turkish translation updated (PHP and JavaScript).

= 1.10.0 =
* Seven new blocks for software and service companies: Product tour (tabs with drawn screens in browser and phone frames), Price table (monthly / yearly switch without JavaScript), Feature comparison, Integrations (category filter), Changelog, Status strip and Request form (WhatsApp or email, nothing stored).
* Turkish translation updated (PHP and JavaScript).

= 1.9.0 =
* Four new blocks for fashion and product brands: Lookbook viewer (rail or editorial stack, look numbers, pieces with prices and links, shop-the-look link), Size guide (cm / inch switch, highlighted size, how to measure), Traceability panel (stages with partner, place and distance, total distance) and Stockists (grouped by city with a city filter).
* Turkish translation updated (PHP and JavaScript).

= 1.8.0 =
* Three new blocks for restaurants, bars and venues: Restaurant menu (printed-menu layout, diet and allergen markers, optional Menu structured data), Reservation (band with a live open-now line, WhatsApp request form, sticky phone bar) and Events (list or cards, past dates hidden, optional Event structured data).
* Plugin URI points to the new doruva.com product page (Turkish URL in the translation).
* Turkish translation updated (PHP and JavaScript).

= 1.7.0 =
* Four new blocks for architecture, landscape and design practices: Project index (a typographic table or an image grid with typology filters, a view switch that works without JavaScript, a total area and a pointer preview), Drawing viewer (plans and sections as SVG line drawings with tabs, scale bars and north arrows), Material palette and Project data.
* Text marquee and logo marquee: a visible pause/play button (WCAG 2.2.2). The text marquee now moves only once the button is in place, so without JavaScript it stands still.
* Fixed: the logo marquee and the text marquee shared one keyframe name, so the logo marquee jumped back at half its length. Each now has its own.
* The SVG sanitiser also keeps `stroke-dashoffset`, `stroke-opacity`, `fill-opacity` and `vector-effect`.
* Turkish translation updated (PHP and JavaScript).

= 1.6.0 =
* Six new blocks for agency and portfolio sites: Work grid (case studies as a mosaic or an index list, a second frame on hover and focus, discipline filters that are plain links and filter in place with JavaScript, and a label or cover that follows fine pointers), Kinetic heading (one word changes in turn, twice through the list; the full sentence is always available to screen readers), Text marquee (a CSS-only looping band of words that stops with reduced motion), Still reel (frames that cross-fade with a counter, a progress line and a pause button; the first frame can load with high priority), Credits (project credits by team) and Awards list (year, programme with a drawn mark, category, project and level, with a summary line).
* Turkish translation updated (PHP and JavaScript).

= 1.5.0 =
* Four new blocks for personal blogs: Now list (a "now" page with the date of the last update), Reading list (books, records and podcasts as drawn covers or a list, with status, rating and a note), Year archive (every post grouped by year on a timeline, with milestones and a year index) and Photo diary (taped prints with date, place and caption; scattered, grid or strip).
* Turkish translation updated (PHP and JavaScript).

= 1.4.0 =
* Six new blocks for magazines and editorial blogs: Story grid (lead story and smaller stories from real posts), Issue contents, Sidenote, Author cards, Issue covers and Newsletter signup.
* New helpers for reading time (filter doruva_blocks_words_per_minute) and a post's primary section.
* Turkish translation updated (PHP and JavaScript).

= 1.3.0 =
* Six new blocks for engineering, industrial and contracting sites: Data sheet, Project grid (sector and country filters that work without JavaScript), Certifications (drawn seals), Safety statistics (live day counter, five-year trends, targets), Job listings (native disclosures, closing dates) and Office locations (drawn survey-style map from coordinates).
* Section transition: new "truss girder" shape.
* New filter doruva_blocks_map_region for map regions.
* Turkish translation updated (PHP and JavaScript).

= 1.2.0 =
* New blocks for furniture and product-catalogue sites: Product cards (second photo on hover and focus, grid or lookbook rail), Finish swatches (accessible radio group, works without JavaScript), Dimension sheet (measured drawing generated on the server for tables, round tables, coffee tables, chairs, sofas, beds, loungers and cabinets) and Lookbook hotspots.
* Section transition: new "dovetail joint" shape.
* Turkish translation updated (PHP and JavaScript).

= 1.1.0 =
* New blocks: Doctors (cards or full profiles), Departments, Opening hours (today highlighted on the client, phone and WhatsApp buttons) and Package comparison (accessible table).
* Hero: new "split" variant – text on the page colour beside a framed photo, key-figures card overlapping the photo. The photo stays the eager, high-priority LCP image.
* Section transition: new "soft arc" shape.
* Editor: blocks can have several repeaters (used by Package comparison) and select fields inside repeater items.
* Small drawn icon set (filterable with doruva_blocks_icons).
* Turkish translation updated (PHP and JavaScript).

= 1.0.0 =
* First release: twelve dynamic blocks, local profile photos, Turkish translation.

== Upgrade Notice ==

= 1.12.0 =
Five new blocks for content creators. Existing blocks are unchanged.

= 1.11.0 =
Three new photography blocks. Existing blocks are unchanged.

= 1.10.0 =
Seven new blocks for software and service companies. Existing blocks are unchanged.

= 1.9.0 =
Four new blocks for fashion brands: lookbook viewer, size guide, traceability panel and stockists. Existing blocks are unchanged.

= 1.8.0 =
Three new blocks for restaurants: menu, reservation and events. Existing blocks are unchanged.

= 1.7.0 =
Four new blocks for architecture sites, and a pause button on marquees. Existing blocks are unchanged.

= 1.6.0 =
Six new blocks for agency sites. Existing blocks are unchanged.

= 1.5.0 =
Four new blocks for personal blogs. Existing blocks are unchanged.

= 1.4.0 =
Six new editorial blocks for magazines and blogs. Existing blocks are unchanged.

= 1.3.0 =
Six new blocks for engineering and industrial sites and a truss section transition. Existing blocks are unchanged.

= 1.2.0 =
Four new blocks for product catalogues and a dovetail section transition. Existing blocks are unchanged.

= 1.1.0 =
Four new blocks for clinic and service sites, a split hero and a soft-arc section transition. Existing blocks are unchanged.

= 1.0.0 =
First release.
