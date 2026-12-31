# Bootstrap 6 Plugin for DokuWiki

HTML-like [Bootstrap 6](https://getbootstrap.com/) UI components, inline [Bootstrap Icons](https://icons.getbootstrap.com/) SVGs, and a migration CLI for [DokuWiki](https://www.dokuwiki.org/).

Designed as a companion to [dokuwiki-template-bootstrap6](https://github.com/viasnake/dokuwiki-template-bootstrap6).

## Requirements

- DokuWiki (PHP 8.1+)
- [Bootstrap 6 Template](https://github.com/viasnake/dokuwiki-template-bootstrap6) (recommended)

## Installation

Install via DokuWiki's **Extension Manager**, or download `dokuwiki-plugin-bootstrap6.zip` from [Releases](https://github.com/viasnake/dokuwiki-plugin-bootstrap6/releases/latest) and extract `bootstrap6/` into `lib/plugins/bootstrap6`. Bundled Bootstrap Icons SVGs (`assets/icons/`) are included; no build step is required on the server.

## Syntax

All components use HTML-like tags with consistent `theme` (`primary`, `secondary`, `success`, `danger`, `warning`, `info`) and `variant` (`solid`, `outline`, `subtle`) attributes:

```html
<icon name="info-circle" />
<icon name="star-fill" theme="warning" size="1.25em" />

<alert theme="info" dismissible>Notice message</alert>
<callout theme="warning" title="Heads up">Important note</callout>
<card title="Card title" footer="Footer">Card content</card>

<grid><row><col md="6">Left</col><col md="6">Right</col></row></grid>

<tabs>
  <tab title="Overview" active>First tab content</tab>
  <tab title="Details">Second tab content</tab>
</tabs>

<accordion>
  <item title="Question 1" open>Answer 1</item>
  <item title="Question 2">Answer 2</item>
</accordion>

<dialog title="Details" button="Open dialog" theme="primary">Dialog body</dialog>
<drawer title="Notes" button="Open drawer" placement="end">Drawer body</drawer>
<toast title="Saved" button="Show toast" theme="success">Changes saved.</toast>
<collapse title="Show details">Hidden content</collapse>

<carousel indicators>
  First slide content (or `{{image1.png|Caption}}`)
  ----
  Second slide content (or `{{image2.png|Caption}}`)
</carousel>

<tooltip text="Helpful hint">Hover me</tooltip>
<popover title="More info" content="Popover explanation">Click me</popover>
<sticky top="5rem" right="1.5rem">Floating shortcut panel</sticky>
<text theme="warning" size="lead">Lead text</text>
<list numbered>
  - First item
  - Second item
</list>

<badge theme="primary" variant="subtle">New</badge>
<button theme="primary" variant="outline">[[start|Home]]</button>
<progress value="75" theme="success" label="75%" />
```

## Migration CLI (from `bootswrapper` / `icons`)

Preview legacy syntax conversions across all wiki pages without modifying files:

```bash
php bin/plugin.php bootstrap6 migrate --dry-run
```

Apply conversions safely (saved via DokuWiki's revision history so every page can be reverted):

```bash
php bin/plugin.php bootstrap6 migrate --apply
```

## Development

```bash
mise trust && mise install
npm install

mise run build
mise run lint-php
mise run test
```

## Acknowledgements

This plugin is an independent, clean-room implementation under the Apache License 2.0 and shares no code with existing plugins. It was inspired by [Bootstrap Wrapper Plugin](https://github.com/giterlizzi/dokuwiki-plugin-bootswrapper) and [Icons Plugin](https://github.com/giterlizzi/dokuwiki-plugin-icons) by Giuseppe Di Terlizzi.

## License

- Plugin code: [Apache License 2.0](LICENSE)
- Bundled icons: [Bootstrap Icons](https://icons.getbootstrap.com/) (MIT License)
