# Common problems

What to check when something looks wrong.

## My home page shows posts, not the page I made

Set it under **Settings**, **Reading**. See [Put it on the front](../getting-started/home-page.md#put-it-on-the-front).

## My page has two large headings

The page title and a hero both show. Pick the [Page, no title](build-a-page.md#give-the-page-one-main-heading) template.

## My logo is tiny

The header shows it 28 pixels high. [Change its size](logo.md#change-its-size).

## My logo is hard to see

It may be dark on the dark style, or light on the light one. Use a logo that reads on your background.

## New pages do not show in my menu

You detached the list of pages to arrange the menu yourself. [Add the page to the menu](../getting-started/menu.md).

## The menu is a button on my laptop

The window is 781 pixels wide or less, or 1023 with a shop. See [Small screens](small-screens.md).

## A button does nothing

Buttons in a new pattern have no real link yet. Select the button and set one.

## I changed the button color and some buttons stayed

A color for all buttons leaves Signal, Go, Quiet and Danger as they are. See [Buttons](../styles/buttons.md).

## My header has a search field, not a button

You saved the header with an earlier version. [Get the button](header.md#if-your-header-has-no-button).

## The search shows no results while I type

The search panel asks your site through the WordPress REST API. Some security plugins close it to visitors. Allow `wp/v2/search` in the plugin, and with WooCommerce `wc/store/v1/products`. Pressing Enter works either way.

## My colors went back

Choosing a style under **Browse styles** replaces the colors. Choose the style first, then [change them](../styles/colors.md).

## An update did not change my header, footer or template

What you saved in the Site Editor is yours, and an update leaves it alone. Reset it to get the theme's version: see [Header](header.md#get-the-themes-header-back) and [Templates](templates.md#go-back-to-the-themes-version).

## I see no All posts link

Your home page is a page, and no page lists your posts. [Set a posts page](../getting-started/home-page.md#make-a-page-for-your-posts).

## There is no cart or account button

See [Shop buttons](header.md#shop-buttons).

## Visitors see Coming soon

WooCommerce hides a new store. See [Open your shop](../shop/open-your-shop.md#open-it-to-visitors).

## Still stuck

Switch off your plugins and see if the problem is still there. Then [report it](../CONTRIBUTING.md#report-a-problem).
