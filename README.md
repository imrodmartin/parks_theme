# Parks Theme

The front-end theme for the **Acquia Drupal 12 Site Building** and **Layout and Theming** courses. In the theming course it's the answer key that trainees rebuild as Parks Build.

A standalone Drupal 11/12 theme with **no base theme and no build step**. Hand
written CSS, twelve regions, and seven Single Directory Components.

## Do not install this directly

Install the recipe instead. It pulls this theme in as a dependency, sets it as
the default theme, enables UI Patterns and places the default blocks:

**https://github.com/imrodmartin/parks_theme_setup**

## What is in it

| | |
|---|---|
| Regions | 12: page_top, header, primary_menu, secondary_menu, breadcrumb, highlighted, help, content, sidebar_first, sidebar_second, footer, page_bottom |
| Components | `hero`, `card`, `card_grid`, `section`, `stat_band`, `alert`, `cta` |
| Templates | page, region, block, site branding, menu block, Program teaser, Program list rows (card grid) |
| Hooks | `src/Hook/ParksThemeHooks.php`: a `parks-node-type--TYPE` body class and a `page--node--TYPE` template suggestion |
| Config | 11 default block placements in `config/optional/` |
| Build step | none. No Node, no Sass, no bundler. |

Core SDC makes a component renderable but not *placeable*. The recipe enables
[UI Patterns](https://www.drupal.org/project/ui_patterns), which is what puts
these seven components into Layout Builder's **Add block** panel.

## Requirements

Drupal 11.3 or later, or Drupal 12. 11.3 is the first release where themes can use object-oriented hook classes.

## Licence

GPL-2.0-or-later
