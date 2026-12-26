=== Plastc ===
Contributors: thomasguillot
Requires at least: 7.2
Tested up to: 7.2
Requires PHP: 8.3
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

The block theme of the Plastc library: molded-plastic neumorphism for WordPress.

== Description ==

Plastc is the block theme of the Plastc library (thomasguillot/plastc-tailwind). The library is the design source: its color tokens, its depth grammar, its components and its example screens are what this theme translates into theme.json, block styles, templates and patterns.

The grammar is short. The page is a warm housing. Parts you press are raised and go down under the pointer. Parts that hold input or output are recessed. Planes are separated by a molded seam, never by a drop shadow. Readouts are small LCDs.

The theme is light by default and ships a Dark style. It has no build step. Presses use CSS only and respect the reduced-motion preference.

== Block styles ==

* Button: Signal, Go, Quiet, Danger (the default button is the raised part). Buttons keep their molded look in any color you choose, in Styles or on one button.
* Group and Column: Panel, Panel featured, Well, LCD. Group also has Alert and Alert danger.
* Columns: Seams, Bays.
* Paragraph: Badge (plain, OK, warn, danger and signal lamps), Tag, Engraved, Hint.
* Heading: Display, Engraved. Post Title and Query Title: Display.
* List: Check list, Timeline, Description list, Logo strip.
* Quote: Testimonial. Table: Compare. Post Terms: Tags.

When you change the background color of buttons, check their text color too: it is in the same panel, and the theme does not adjust it for you.

In a Timeline list, put the time of an entry in italics to set it on its own line. In a Description list, put the value in bold.

== Layouts ==

* The posts page opens with the newest post in a large panel. The others follow as a log: the date in a readout, the category, the title, a line of text, the author and the picture. Archives and search results use the same log.
* The ten most used categories are a row of keys above the log, next to a search field.
* An article opens with a wide panel: a label strip with the date, the author, the reading time and the category, then the title beside the picture. The text is a narrow column, and two large keys lead to the posts before and after it.
* The menu folds into a round key at 781 pixels wide and below. With WooCommerce active the header also holds the cart and account keys, and the menu folds at 1023 pixels and below.

== WooCommerce ==

Plastc works with and without WooCommerce. With it active the theme adds:

* Templates: product catalog (also used for categories, tags, brands and attributes), product search results, single product, cart, checkout, order confirmation and coming soon, plus the Mini-Cart and Checkout Header parts.
* A cart key with a count and an account key in the header, and both in the small-screen menu.
* A catalog with a control panel across the top: the name, a readout of the results, a key for each category, and keys that open the price, attribute, rating and stock filters. The products are wide panels, two to a row.
* A Key block style for the WooCommerce product filters, which puts a filter behind a key.
* A product page as one panel: the name, the picture and its keys, then a deck with the price, the options and the button. The description, the specifications, the reviews and the related products follow.
* An order summary that looks like a printed receipt, in the cart, the checkout and the order confirmation.
* Styles for the WooCommerce blocks and for My account: prices as LCD readouts, stock and order status as lamps, quantities as a stepper of two keys, notices, forms and tables.
* Nine patterns: product hero, featured products, new arrivals, best sellers, categories, sale band, reviews, shipping and returns, and a store home page.

Without WooCommerce none of these load. A header you saved in the Site Editor before installing WooCommerce does not get the two keys by itself: reset the header, or add the Mini-Cart and Customer account blocks.

Tested with WooCommerce 11.4.1. The scripts on shop pages are WooCommerce's own.

== Not included ==

Parts of the library that need JavaScript or have no block to sit on are left out: menus, dialogs, tabs, comboboxes, the calendar, toasts, and the light and dark switch. Use the Dark style in the Site Editor instead of the switch. The sheets are the small-screen menu, which WordPress's Navigation block opens and closes, and in a shop the cart and the product filters, which WooCommerce opens and closes.

== Changelog ==

= 1.0.0 =
* First version.
* Light and Dark styles, block styles named after the parts of the Plastc library, seven templates, eleven patterns.
* WooCommerce support: seven shop templates, nine shop patterns, a cart key and an account key in the header, and styles for the shop, the cart, the checkout and My account.
* Right-to-left support through logical CSS properties. The light stays at the top left in both directions.
* A small-screen menu: a round key in the header opens the Navigation Overlay template part, a sheet in the float depth with the menu and the search field.
* Focus rings for links, buttons, fields and selects are set in theme.json, where the Styles panel can edit them.
* Edges for forced-colors mode, where shadows are not drawn.
* Accessibility pass: see accessibility.txt for what was tested and what was not.

== Copyright ==

Plastc WordPress Theme, (C) 2026 Thomas Guillot.
Plastc is distributed under the terms of the GNU GPL.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

This theme bundles the following third-party resources:

Plastc library (plastc.css): color tokens, shadow recipes and component measurements, rewritten in theme.json and style.css
Copyright (c) Thomas Guillot
License: MIT License
Source: https://github.com/thomasguillot/plastc-tailwind

Geist and Geist Mono fonts
Copyright 2024 The Geist Project Authors (https://github.com/vercel/geist-font)
License: SIL Open Font License, Version 1.1 (see assets/fonts/geist/OFL.txt and assets/fonts/geist-mono/OFL.txt)
Source: https://www.npmjs.com/package/@fontsource-variable/geist and https://www.npmjs.com/package/@fontsource-variable/geist-mono (version 5.3.1)

The file structure follows Ipsum, the WordPress 7.2 default theme
Copyright 2026 WordPress.org and contributors
License: GNU General Public License v2 or later
Source: https://wordpress.org/themes/ipsum/

The picture in screenshot.png is a capture of the theme's own patterns and holds no third-party image.
