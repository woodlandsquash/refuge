# Refuge Customizer

WordPress plugin for Refuge Outreach Services. It holds interactive pieces. Close the Gap Animation and the hero title are the first two.

The published page always shows each piece. In the WordPress editor and the Divi builder, Close the Gap shows a short placeholder unless you turn its preview on. The hero title shows in the editor by default.

## On staging

Staging is [erikl38.sg-host.com](https://erikl38.sg-host.com). Activate the plugin there yourself.

1. In WordPress admin, open **Plugins**. If **Harvest Story** is still listed, delete it. The old folder has been removed.
2. Activate **Refuge Customizer**.
3. Open **Refuge Customizer**. Edit **Close the Gap Animation**: the stage title, six circle beats, three bottom-bar stats, narrative, and button. **Show in WordPress and Divi admin preview** stays off unless you want the full scroll scene inside the builder.
4. On the same screen, edit **Hero Title**: white text above, yellow underlined text, yellow text, and optional white text below. Leave white text below empty to hide that line. Its preview switch is on.
5. In a Divi **Code** module, use:

```
[refuge_hero_title]
```

Replace any old `[harvest_story]` shortcode with:

```
[close_the_gap_animation]
```

6. Save the page. If cache is on, purge it and reload the live page. If Refuge Customizer is already active, you do not need to activate it again. The new title is available as soon as the files are on the site.

## If the plugin is not in the list yet

Upload the `refuge-customizer` folder to `wp-content/plugins/refuge-customizer/` so `refuge-customizer.php` is in that folder, then activate **Refuge Customizer**.
