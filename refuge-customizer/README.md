# Refuge Customizer

WordPress plugin for Refuge Outreach Services. It holds interactive pieces. Close the Gap Animation is the first one.

The published page always shows the full animation. In the WordPress editor and the Divi builder it shows a short placeholder unless you turn preview on.

## On staging

Staging is [erikl38.sg-host.com](https://erikl38.sg-host.com). Activate the plugin there yourself.

1. In WordPress admin, open **Plugins**. If **Harvest Story** is still listed, delete it. The old folder has been removed.
2. Activate **Refuge Customizer**.
3. Open **Refuge Customizer**. Edit **Close the Gap Animation**: the stage title, six circle beats, three bottom-bar stats, narrative, and button. **Show in WordPress and Divi admin preview** stays off unless you want the full scroll scene inside the builder.
4. In a Divi **Code** module, replace any old `[harvest_story]` shortcode with:

```
[close_the_gap_animation]
```

5. Save the page. If cache is on, purge it and reload the live page.

## If the plugin is not in the list yet

Upload the `refuge-customizer` folder to `wp-content/plugins/refuge-customizer/` so `refuge-customizer.php` is in that folder, then activate **Refuge Customizer**.
