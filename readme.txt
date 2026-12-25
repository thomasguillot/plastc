=== Plastc ===
Contributors: thomasguillot
Requires at least: 7.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

The block theme of the Plastc library: molded-plastic neumorphism for WordPress.

== Description ==

Plastc is the block theme of the Plastc library (thomasguillot/plastc-tailwind). The library is the design source: its colour tokens, its depth grammar, its components and its example screens are what this theme translates into theme.json, block styles, templates and patterns.

The grammar is short. The page is a warm housing. Parts you press are raised and go down under the pointer. Parts that hold input or output are recessed. Planes are separated by a moulded seam, never by a drop shadow. Readouts are small LCDs.

The theme is light by default and ships a Dark style. It has no build step and adds no front-end JavaScript. Presses use CSS only and respect the reduced-motion preference.

== Block styles ==

* Button: Signal, Go, Quiet, Danger (the default button is the raised part).
* Group and Column: Panel, Panel featured, Well, LCD. Group also has Alert and Alert danger.
* Columns: Seams.
* Paragraph: Badge (plain, OK, warn, danger and signal lamps), Tag, Engraved, Hint.
* Heading: Display, Engraved. Post Title and Query Title: Display.
* List: Check list, Timeline, Description list, Logo strip.
* Quote: Testimonial. Table: Compare. Post Terms: Tags.

In a Timeline list, put the time of an entry in italics to set it on its own line. In a Description list, put the value in bold.

== Not included ==

Parts of the library that need JavaScript or have no block to sit on are left out: menus, dialogs, tabs, comboboxes, the calendar, toasts, the segmented control as a filter, and the light and dark switch. Use the Dark style in the Site Editor instead of the switch. The one sheet is the small-screen menu, which WordPress's Navigation block opens and closes.

== Changelog ==

= 0.1.0 =
* First version.
* Light and Dark styles, block styles named after the parts of the Plastc library, six templates, eleven patterns.
* Right-to-left support through logical CSS properties. The light stays at the top left in both directions.
* A small-screen menu: a round key in the header opens the Navigation Overlay template part, a sheet in the float depth with the menu and the search field.
* Focus rings for links, buttons, fields and selects are set in theme.json, where the Styles panel can edit them.
* Edges for forced-colours mode, where shadows are not drawn.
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

Plastc library (plastc.css): colour tokens, shadow recipes and component measurements, rewritten in theme.json and style.css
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
