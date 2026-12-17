# Refuge Customizer

WordPress plugin for Refuge Outreach Services. It holds interactive pieces. Close the Gap Animation and the hero title are the first two.

The published page always shows each piece. In the WordPress editor and the Divi builder, Close the Gap shows a short placeholder unless you turn its preview on. The hero title shows in the editor by default.

## On staging

Staging is [erikl38.sg-host.com](https://erikl38.sg-host.com). Activate the plugin there yourself.

1. In WordPress admin, open **Plugins**. If **Harvest Story** is still listed, delete it. The old folder has been removed.
2. Activate **Refuge Customizer**.
3. Open **Refuge Customizer → Close the Gap Animation**. Edit the stage title, six circle beats, three bottom-bar stats, narrative, and button. **Show in WordPress and Divi admin preview** stays off unless you want the full scroll scene inside the builder.
4. Open **Refuge Customizer → Hero Title**. Edit white text above, yellow underlined text, yellow text, and optional white text below. Leave white text below empty to hide that line. **Show in WordPress and Divi admin preview** stays on, so the Visual Builder shows the title on a dark strip. The live page stays white text, left aligned, at the site’s normal H1 size. If a Code module still shows the raw shortcode, save and reload the builder; the plugin runs the shortcode when Divi leaves `[refuge_hero_title]` or `&#91;refuge_hero_title&#93;` in the module. The published page always renders it.
5. In a Divi **Code** module, use:

```
[refuge_hero_title]
```

Replace any old `[harvest_story]` shortcode with:

```
[close_the_gap_animation]
```

6. Save the page. If cache is on, purge it and reload the live page. If Refuge Customizer is already active, you do not need to activate it again. The new title is available as soon as the files are on the site. Leave Divi’s sticky option off on the Code module that holds this shortcode. Divi sticky fights the plugin’s own sticky scroll.

On the last Close the Gap beat the circle keeps its aside size. On a wide screen the gaps above the circle and above the stats bar are 40px, and the brown bar stays at the bottom of the screen so the next section does not jump into view. On a phone the circle, the closing text, and the stats bar stack with a small gap, and the page scrolls normally. Scrolling does not replay the animation. To turn that off, set `LOCK_FINAL_FRAME` to `false` at the top of `assets/js/close-the-gap.js`, deploy that file, purge cache, and refresh.

## If the plugin is not in the list yet

Upload the `refuge-customizer` folder to `wp-content/plugins/refuge-customizer/` so `refuge-customizer.php` is in that folder, then activate **Refuge Customizer**.
