SMARTSITE THEME 2.3.0

A responsive dark WordPress theme for SmartSite, designed to work with Elementor.

WHAT'S INCLUDED
- Homepage with hero, orbit graphic, six service cards, process section and CTA.
- Six expanded service pages with audience, common challenges, service lists, technology tags, FAQ, related services and contact CTA.
- Original inline SVG illustrations for each service (no external image licence required).
- About and Contact fallback content.
- Blog, single post, archive, search and 404 templates.
- Elementor page content support, including empty-page edit/preview mode.
- Elementor Theme Builder header/footer display locations with theme fallback header/footer.
- WordPress Custom Logo support, Primary and Footer menu locations.
- Customizer fields for optional contact email, phone and footer note.
- Responsive mobile menu with Escape key support and skip-to-content link.

IMPORTANT HOMEPAGE FIX
front-page.php explicitly renders the SmartSite homepage design when WordPress is set to display latest posts at the root. If a static Home page is selected and has Elementor content, it renders that content. If it is empty, it renders the theme's homepage design.
You do not need to create a Home page to see the homepage design. If you prefer a static page, create Home and assign it in Settings > Reading.

ELEMENTOR
- Normal page content is rendered using the_content().
- When Elementor editor or preview is active, the_content() is called even on an empty page so Elementor can initialise its editing canvas.
- To use Elementor Theme Builder header/footer, create a Header/Footer template and assign its display conditions. The theme uses Elementor's header/footer locations when available; otherwise it shows its built-in header/footer.
- Elementor's Canvas page template can intentionally hide the theme header/footer; use Default or Full Width if you want them visible.

RECOMMENDED SLUGS
it-infrastructure
open-source-solutions
server-cloud
containers-virtualisation
website-development
security-connectivity
about
contact
blog

INSTALL / UPDATE
1. Back up WordPress files and database.
2. Appearance > Themes > Add New > Upload Theme.
3. Upload smartsite-theme-2.2.4.zip. If replacing an installed theme, use a backup and update carefully.
4. Activate SmartSite.
5. Settings > Permalinks > Save Changes.
6. Clear WordPress, server, and browser caches.
7. Configure Appearance > Menus and assign Primary Menu / Footer Menu.
8. Optional: Appearance > Customize > SmartSite Contact Details.

CONTACT FORM
Add a Fluent Forms form to the Contact page with Elementor's Shortcode widget or Fluent Forms widget. The theme does not send messages on its own.

IMAGES
Service illustrations are original inline SVG graphics. To use real project screenshots or photos, upload your own images to Media Library and add them to Elementor sections. No customer testimonials, client logos, certifications, prices or performance statistics are invented.

SEO
Use one SEO plugin (e.g. Rank Math) for titles, descriptions, canonical URLs and schema. Avoid duplicating Organization/LocalBusiness schema in the theme if the SEO plugin already provides it.


Version 2.2.4: refined homepage orbit graphic, animated rings and nodes, technology labels, mobile adjustments, and reduced-motion support.

Version 2.2.4: added custom inline SVG icons to the homepage IT / Open Source / AI highlights, with responsive sizing.

Version 2.2.4: refined homepage technology badges with inline SVG logos; fixed crowded/overlapping technology line; added a five-step visual process section, homepage FAQ accordion and contact call-to-action; improved responsive layouts for tablet and mobile.

Version 2.2.4: moved the homepage technology logo strip below the hero grid so it no longer overlaps the orbit cards; adjusted spacing for desktop, tablet and mobile.

Version 2.2.4: added gentle independent floating motion and hover glow to the technology logo marks, with reduced-motion accessibility support.

Version 2.2.5: capitalised the fallback header and footer wordmark to display SmartSite.ie.

Version 2.3.0: added a homepage contact form section between the FAQ contact prompt and final project CTA. It renders Fluent Forms shortcode [fluentform id="1"] when the plugin is active.


Version 2.3.0: Adds a styled Fluent Forms newsletter subscription section (form ID 2) above the footer columns. Confirm Fluent Forms form ID 2 is your newsletter subscription form before publishing.

Version 2.4.0: homepage hero cards now float gently, plus three extra cards (Websites & Stores, AI Automation, Managed Hosting). Extra cards are hidden on small phones; motion respects reduced-motion settings.

Version 2.5.0: homepage hero cards now travel slowly around the orbit (JavaScript, one lap about every 75 seconds). They pause on hover; no-JS, phone and reduced-motion visitors keep the static/floating layout.

Version 2.6.0: hero orbit gets glowing dashed links from the core to each card and a depth effect (cards at the front are larger and brighter, cards at the back smaller and dimmer). Card titles stay on one line on desktop.

Version 2.7.0: SmartSite S logo mark in the orbit core, header and footer; electric pulses travel along the links; phones show six orbiting cards.

Version 2.9.0: Article redesign — hero image, reading time, sticky table of contents, reading progress bar, styled lists, tables, FAQ, callouts, CTA box and related posts.
Version 2.8.2: Blog cards — images are no longer cropped.
Version 2.8.1: Blog — styled pagination (Newer / Older), consistent card images, managed-hosting band under the post list.
Version 2.8.0: SmartSite Form Guard — spam protection for Fluent Forms (honeypot, browser marker, minimum fill time, gibberish and phone checks, per-IP hourly limit).
