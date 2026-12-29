=== Plastc ===
Contributors: thomasguillot
Requires at least: 7.2
Tested up to: 7.2
Requires PHP: 8.3
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A theme with a soft, molded plastic look for blogs and WooCommerce shops. Buttons go down when you press them. Comes in light and dark.

== Description ==

Plastc gives a blog or a WooCommerce shop the look of soft, molded plastic.

The whole page is one warm, matte surface. Anything you can press is raised and goes down when you press it. Anything you type into or read a value from is set into the surface. Sections are divided by a fine molded line, never by a drop shadow. Dates, prices and counts sit in small LCD readouts.

The theme is light by default and comes with a Dark style, which you choose in Appearance > Editor > Styles. There is no switch for visitors to change between light and dark. Visitors get two small scripts, for the search and for the Back to top link, and nothing moves when a visitor has asked for reduced motion.

== Block styles ==

Select a block and open its Styles panel to find these. The pattern Style guide shows most of them on one page.

* Button: the default (the editor calls it Fill) is a raised neutral button. Signal is orange, for the one main action on a page. Go is green, for confirming. Quiet has no plate, for secondary links. Danger has red text, for deleting.
* Group and Column: Panel is an outlined box, "Panel, featured" the same box with a stronger outline, Well a recessed tray, LCD a green readout. Group also has Alert, a box with a green dot for good news, and "Alert, danger", with a red dot for problems.
* Columns: Seams draws a fine line between the columns. Bays also frames them as one panel.
* Paragraph: Badge is a small label with a colored dot (gray, green, amber, red or orange). Tag is a small outlined label. Engraved is a small label in capitals. Hint is a small note under something.
* Heading: Display is large and tight, Engraved a small label in capitals. Post Title and Query Title also have Display.
* List: Check list, Timeline, Description list, Name strip (names side by side in a row).
* Quote: Testimonial, without the line beside it. Table: Compare, with the choices centered in columns. Post Terms: Tags, as small outlined labels.
* Search: Icon, a round button that opens a search panel.

Buttons keep their molded look in any color you choose, in Styles or on one button. A color you choose for all buttons does not change Signal, Go, Quiet and Danger, which have colors of their own. When you change the background color of buttons, check their text color too: it is in the same panel, and the theme does not adjust it for you.

In a Timeline list, put the time of an entry in italics to set it on its own line. In a Description list, put the value in bold.

== Colors ==

The colors in the color picker are named after what they are for:

* Housing is the page background. Housing Up is a lighter shade of it, for menus, and Housing Down a darker one, for fields and recessed trays. Well is darker still, for what lies behind the page numbers and the row of categories.
* Ink is for text and headings. Ink 2 is softer, for secondary text, Ink 3 is for placeholders and Ink Off for what is switched off.
* Seam is for the fine lines between sections, Edge for the outline of fields.
* Signal is the orange of the main button and Signal Up its lighter shade. Signal Ink is for text on that orange, Signal Text for orange text on the page. Go, Go Up and Go Ink are the same in green.
* Danger, Warn and OK are for text about a problem, a warning or good news. Lamp Warn and Lamp Danger are for the small dots beside such text.
* LCD is the green of the readouts, LCD Ink and LCD Dim the main and the smaller text on it.
* Focus is the outline around what the keyboard is on.

== Layouts ==

* The posts page opens with the newest post in a large panel. The others follow as a list: the date in a readout, the category, the title, a line of text, the author and the picture. Archives and search results use the same list.
* The header shows the logo 28 pixels high and as wide as its shape needs, so that a wide logo with words in it can be read. Where the screen is too narrow for it, a wide logo is drawn smaller. To make it another size, set the image width on the Site Logo block in the Header template part, and in Checkout Header if you have a shop.
* The search button in the header opens a panel, also with Ctrl+K or ⌘K. It shows pages, posts and products while you type. The results come from your own site only. The button is the Search block with the Icon style. Pick the Default style to have a field instead.
* The ten most used categories are a row of buttons above the list, next to a search field.
* An article opens with a wide panel: a strip with the date, the author, the reading time and the category, then the title beside the picture. If you write an excerpt, it follows the title. The text is a narrow column, and two large buttons lead to the posts before and after it.
* On screens up to 781 pixels wide the menu becomes a round button. With WooCommerce active the header also holds the cart and account buttons, and the menu becomes a button at 1023 pixels.
* The template "Page, no title" shows a page without its title, for a page made of patterns that have large headings of their own. The two hero patterns and the store home page bring the main heading (H1) of a page: use them on the front page or with this template. With other patterns, set the first heading of the page to level 1.

== WooCommerce ==

Plastc works with and without WooCommerce. The shop needs WooCommerce 11.4 or later. With it active the theme adds:

* Templates: product catalog (also used for categories, tags, brands and attributes), product search results, single product, cart, checkout, order confirmation and coming soon, plus the Mini-Cart and Checkout Header parts.
* A cart button with a count and an account button in the header, and both in the small-screen menu.
* A catalog with a control panel across the top: the name, a readout of the results, a button for each category, and buttons that open the price, attribute, rating and stock filters. The products are wide panels, two to a row.
* A block style called Key for the WooCommerce product filters. It turns a filter into a button that opens it.
* A product page as one panel: the name, the picture and its thumbnails, then a bar with the price, the options and the button. The description, the specifications, the reviews and the related products follow.
* An order summary that looks like a printed receipt, in the cart, the checkout and the order confirmation.
* Styles for the WooCommerce blocks and for My account: prices as LCD readouts, stock and order status as colored dots, quantities with a minus and a plus button, notices, forms and tables.
* Nine patterns: product hero, featured products, new arrivals, best sellers, categories, sale band, reviews, shipping and returns, and a store home page. The sale band shows only while something is on sale, and the best sellers once something is sold. Text in brackets is a placeholder: put your own terms there before you publish.

A menu made from the list of pages leaves out the cart, checkout and account pages, and the terms and refund policy pages. Other lists of pages leave out the first three. To show one of them in a menu, add a link to it by hand.

Without WooCommerce none of these load. On saved pages the products do not show then, and neither does the message for a list without products. What you put there yourself stays. A shop section or a product hero that has only the texts of the theme goes whole. When something of your own is in it, its headings and texts stay with it, and only the buttons All products and Go to the shop go. A header you saved in the Site Editor before installing WooCommerce does not get the two buttons by itself: reset the header, or add the Mini-Cart and Customer account blocks.

Tested with WooCommerce 11.4.1. The other scripts on shop pages are WooCommerce's own.

== Documentation ==

How to set up the theme and change it, step by step and with pictures: https://plastc-wp.space.fast

For AI assistants, a list of all the documentation pages: https://plastc-wp.space.fast/llms.txt

== Changelog ==

= 1.0.0 =
* First version.
* Light and Dark styles, block styles, eight templates and eleven patterns.
* WooCommerce support: seven shop templates, nine shop patterns, a cart button and an account button in the header, and styles for the shop, the cart, the checkout and My account.
* Right-to-left support. Shadows keep their direction in right-to-left languages.
* A search button in the header that opens a panel, with results while you type: pages, posts, and products with their prices.
* A small-screen menu: a round button in the header opens a panel that slides in with the menu. The Navigation Overlay template part holds it.
* Focus rings for links, buttons, fields and selects, which you can edit in the Styles panel.
* One set of times and curves for everything that moves, in theme.json. With reduced motion set on the device, nothing slides or turns.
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

Two icons from Lucide, in style.css: "chevron-down" and "x"
Copyright (c) 2026 Lucide Icons and Contributors. Both come from Feather, Copyright (c) 2013-present Cole Bemis
License: ISC License, and MIT License for what comes from Feather
Source: https://github.com/lucide-icons/lucide

Two icons from the WordPress icons package (@wordpress/icons), in inc/search.php and assets/css/search.css: "search" and "close"
Copyright 2016-2026 by the contributors
License: GNU General Public License, version 2 or later
Source: https://github.com/WordPress/gutenberg/tree/trunk/packages/icons

The file structure follows Ipsum, the WordPress 7.2 default theme
Copyright 2026 WordPress.org and contributors
License: GNU General Public License v2 or later
Source: https://wordpress.org/themes/ipsum/

screenshot.png shows the theme's patterns with the author's own demo text and logo, GPLv2 or later, and holds no third-party image. The demo text and logo do not come with the theme.
