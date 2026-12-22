# Elementor editing (theme 15.0.0, current release 15.0.1)

Every page of cisternofhopefoundation.org can be edited in **Elementor** (the free plugin, no Pro needed), in the same way as the Smile Community Centre site, without changing the design or the way giving, the Hope Market, programmes, stories and security work.

## How it works

| Piece | Where | What it does |
|---|---|---|
| Section widgets | `cohf-child/elementor/sections/<page>/NN-*.php`, `inc/elementor/registry.php` | Every section of every page template (97) is an Elementor widget in the **Cistern of Hope** panel, plus 13 building blocks (site header, site footer, hero slider, call-to-action band, enquiry form, donation form, impact figures and more). 991 sentences and 28 photo slots are editable per widget. |
| Widget base | `inc/elementor/widget-base.php` | Texts, Photos and Style (background, spacing, colours, typography) for each widget. An empty box keeps the wording from Foundation > Site Text. |
| Layout for Elementor pages | `elementor-page.php` | The theme header and footer around the page's Elementor layout. |
| Set-up screen | `inc/elementor/admin.php` (Foundation > Elementor) | Builds an Elementor layout for each page from its current design, switches any page back to its classic layout, and chooses the Elementor header and footer. |
| Header and footer | `template-parts/site-header.php`, `template-parts/site-footer.php` | Shared by the classic theme and the Elementor header and footer templates. |
| Styles | `assets/css/elementor.css` | Removes Elementor's extra spacing round theme sections; keeps the Elementor header sticky. Theme CSS loads after Elementor's. |

The classic page templates in `page-templates/` are unchanged and remain the fallback for any page not built in Elementor (or when Elementor is switched off).

## Regenerating the widgets

After changing a page template, run from the repository root:

```bash
python3 scripts/build-elementor-widgets.py
```

It splits each template into its sections, extracts every visitor-facing string (`__()`, `esc_html_e()` and so on, text domain `cohf-child`) and every photo key, and rewrites `inc/elementor/registry.php` and `inc/elementor/widget-classes.php`. Then run `php -l` on the changed files, bump the version and release as usual.

## Going live (first time)

1. Back up the site (or keep the 14.21.0 theme zip for rollback).
2. Plugins > Add New > **Elementor Website Builder** > Install > Activate.
3. Appearance > Themes > Add New > Upload the 15.0.0 `cohf-child` zip > **Replace active with uploaded**.
4. **Foundation > Elementor > Set up Elementor editing for all pages** (with "Also make the header and footer editable" ticked).
5. Check Home, Support Our Work, a programme page, the shop and the giving form on a phone and a computer.

Rollback: Foundation > Elementor > *Use classic layout* per page, set header/footer to *Theme default*, or deactivate Elementor. Everything returns to the 14.21.0 behaviour.

## Settings applied by the set-up button

Elementor default colours and fonts off (the theme's design system wins), Google Fonts off (fonts stay self-hosted), Font Awesome 4 shim off, Flexbox containers on, Elementor enabled for pages and posts.
