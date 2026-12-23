# Plandalf Checkouts for Serendipity

Add a Buy button, an inline Checkout or a Deadline timer. Sellers need a Plandalf account. Free for your first $2k in sales.

The browser loads Plandalf's script at `https://<host>/js/plandalf-sdk.js` asynchronously once on pages with an element, or on every page if enabled. No API key or server requests to Plandalf are needed. For Deadline timers use your shop's own host. See https://plandalf.com/docs/help/troubleshooting#csp for content security policy settings.

## Install

Download [v1.0.0](https://github.com/plandalf/serendipity_event_plandalf/releases/download/v1.0.0/serendipity_event_plandalf-1.0.0.zip). Extract serendipity_event_plandalf into plugins. In Plugins, open Event Plugins, click Install a new event plugin, search for plandalf and click Install. Set Plandalf host (default admin.plandalf.dev, only subdomains of plandalf.dev), Mode (default Live) and Load on every page (default off).

## Entry and Static Pages tags

Write one per line in entry HTML or a Static Pages body with markup enabled. Use straight double quotes.

    [plandalf buy link="course" label="Join now" frame="modal" size="standard" align="left"]
    [plandalf inline link="course"]
    [plandalf timer timer="spring" frame="inline"]

The Buy button opens a Checkout. Inline Checkout places the form in the page. Deadline timer displays a countdown. Remove the tags before uninstalling to avoid visible text.

- Checkout link (link) accepts a slug or the final path segment of an HTTP or HTTPS link. Timer slug (timer) is required for a Deadline timer and optional on Buy buttons. Use letters, numbers, underscores and hyphens.
- Button text (label) defaults to Buy now. CSS class (class) defaults to plandalf-button. Alignment (align) accepts left, center or right.
- Opens as (frame) accepts modal (Centred box), slideout (Panel from the side), bottom (Sheet from the bottom) or fullscreen (Full screen). Checkout size (size) accepts standard, compact, wide or fullscreen.
- Shows as (frame) accepts inline (In the page), bar (Floating bar) or banner (Strip at the top of the page).
- Mode (mode) accepts live or test. Leave out for the site default. For Test, add your site's address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account; without both the checkout is live even when you choose Test.

Setup guide with screenshots: https://plandalf.com/docs/websites/serendipity

Tested with PHP 8.4.19, Serendipity 2.6.1, PDO SQLite and 2k11: installing, saving settings, writing entries and removing in the admin, with public pages in Chrome at 1280 and 390 pixels. No test payment was made. Run php84 test.php for the unit tests. BSD 3-Clause licence.
