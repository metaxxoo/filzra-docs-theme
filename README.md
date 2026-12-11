# Filzra Docs — Ultra-Fast WordPress Resource & Documentation Directory Theme

[![License: GPL v2+](https://img.shields.io/badge/License-GPLv2%2B-0a6e5c.svg)](https://www.gnu.org/licenses/gpl-2.0.html)
[![WordPress 6.0+](https://img.shields.io/badge/WordPress-6.0%2B-21759b.svg)](https://wordpress.org/)
[![PHP 7.4+](https://img.shields.io/badge/PHP-7.4%2B-777bb4.svg)](https://www.php.net/)
[![PageSpeed 100/100](https://img.shields.io/badge/PageSpeed-100%2F100-10b981.svg)](https://pagespeed.web.dev/)

**Filzra Docs** is a lightweight, zero-bloat, GPLv2+ open-source WordPress theme built for **resource directories, document template hubs, knowledge bases, and developer tool portals**.

- **Live Production Demo**: [https://www.filzra.com/en/](https://www.filzra.com/en/)
- **Live Browser Developer Tools**: [https://www.filzra.com/tools/](https://www.filzra.com/tools/)
- **Companion MCP Server (npm / GitHub)**: [filzra-compliance-mcp](https://github.com/metaxxoo/filzra-compliance-mcp)

![Filzra Docs WordPress Theme Screenshot](screenshot.jpg)

---

## Key Features

- **100/100 PageSpeed Architecture**: Zero jQuery dependency on the frontend, non-blocking font loading (`display=optional`), WP emoji bloat stripped automatically, clean CSS custom properties (`style.css`), and native lazy-loading images.
- **Built-in `resource` Custom Post Type**: Automatically registers `/resources/` archive plus hierarchical `resource_category` (`/resource-category/`) and flat `resource_country` (`/resource-country/`) taxonomies with full REST API & Gutenberg support.
- **Resource Specifications Meta Box**: Native wp-admin meta box for `Download URL`, `Live Preview / Demo URL`, `File Format`, and `File Size`—no heavyweight third-party plugins required.
- **SEO & Accessibility Ready**: Semantic HTML5 (`<header>`, `<main>`, `<article>`, `<figure>`, `<figcaption>`, `<footer>`), breadcrumb navigation, responsive mobile drawer, and clean archive pagination.
- **6 Built-in Client-Side Developer Tool Page Templates** (100% browser-based, zero backend):
  1. `page-tools.php` — Tools Hub Directory
  2. `page-mrz-tool.php` — ICAO 9303 Passport & ID MRZ Parser & Check Digit Validator (TD1 / TD2 / TD3)
  3. `page-iban-tool.php` — ISO 13616 IBAN Mod-97 & SWIFT/BIC Validator
  4. `page-dpi-tool.php` — Print DPI & Millimeter/Pixel Dimension Calculator
  5. `page-balance-tool.php` — Statement Running Balance Verifier
  6. `page-invoice-tool.php` — Printable Commercial Invoice PDF Generator
  7. `page-poa-tool.php` — Proof-of-Address Structured Formatter

---

## Quick Installation

### Option 1: Upload ZIP in WordPress Admin (Recommended)
1. Download the latest `filzra-docs-theme-v1.0.0.zip` from [GitHub Releases](https://github.com/metaxxoo/filzra-docs-theme/releases).
2. In your WordPress dashboard, go to **Appearance → Themes → Add New → Upload Theme**.
3. Upload the ZIP and click **Activate**.
4. Go to **Settings → Permalinks** and click **Save Changes** to flush rewrite rules for `/resources/`.

### Option 2: Git Clone into `wp-content/themes/`
```bash
cd /path/to/wordpress/wp-content/themes
git clone https://github.com/metaxxoo/filzra-docs-theme.git filzra-docs-theme
```
Then activate **Filzra Docs** in **Appearance → Themes**.

---

## Setting Up the Included Developer Tools

To enable any of the built-in browser tools, create a standard WordPress **Page** and select the corresponding template in **Page Attributes → Template**:

| Suggested Slug | Page Template | Description |
| --- | --- | --- |
| `/tools/` | `Free Online Tools Hub` | Overview directory of all client-side tools |
| `/mrz-tool/` | `Passport MRZ Validator` | ICAO 9303 TD1/TD2/TD3 MRZ parser & checksum tool |
| `/iban-tool/` | `IBAN & SWIFT Validator` | ISO 13616 IBAN & ISO 9362 BIC format checker |
| `/dpi-tool/` | `Print DPI Calculator` | Physical mm/inch to 300/600 DPI pixel converter |
| `/balance-tool/` | `Bank Statement Balance Calculator` | Ledger running-balance checker |
| `/invoice-tool/` | `Commercial Invoice Generator` | Multi-currency A4/Letter printable invoice builder |
| `/poa-tool/` | `Proof of Address Formatter` | Structured utility/address layout reference |

---

## Directory Structure

```text
filzra-docs-theme/
├── style.css                        # Theme metadata & full CSS design tokens
├── functions.php                    # CPT, taxonomies, meta boxes & Core Web Vitals cleanup
├── header.php                       # Responsive header, brand mark, primary nav & search
├── footer.php                       # 4-column footer & back-to-top
├── front-page.php                   # Hero search, category chips, resource grid & tools showcase
├── archive-resource.php             # Resource archive & search results
├── single-resource.php              # Resource detail, preview figure, specs card & related items
├── taxonomy-resource_category.php   # Category taxonomy archive
├── taxonomy-resource_country.php    # Region/Country taxonomy archive
├── page.php / single.php / category.php / index.php / 404.php
├── page-*-tool.php                  # 6 standalone client-side developer tool templates
├── screenshot.jpg                   # WordPress theme preview screenshot
└── LICENSE                          # GNU General Public License v2.0 or later
```

---

## License

Licensed under the **GNU General Public License v2.0 or later (GPL-2.0-or-later)**. See [LICENSE](LICENSE) for full terms.
