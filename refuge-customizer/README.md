# Refuge Customizer

WordPress plugin for Refuge Outreach Services. It holds interactive pieces: Close the Gap Animation, the hero title, Our Programs cards, reusable section titles, and the Join Path how-you-can-help section. When Forminator is active, its forms use the same navy, yellow, and type as the rest of the site.

The published page always shows each piece. In the WordPress editor and the Divi builder, Close the Gap shows a short placeholder unless you turn its preview on. The hero title, Our Programs, Section Title, and Join Path show in the editor by default.

## On staging

Staging is [erikl38.sg-host.com](https://erikl38.sg-host.com). Activate the plugin there yourself.

1. In WordPress admin, open **Plugins**. If **Harvest Story** is still listed, delete it. The old folder has been removed.
2. Activate **Refuge Customizer**.
3. Open **Refuge Customizer → Close the Gap Animation**. Edit the stage title, six circle beats, three bottom-bar stats, narrative, and button. **Show in WordPress and Divi admin preview** stays off unless you want the full scroll scene inside the builder.
4. Open **Refuge Customizer → Hero Title**. Edit white text above, yellow underlined text, yellow text, and optional white text below. Leave white text below empty to hide that line. **Show in WordPress and Divi admin preview** stays on, so the Visual Builder shows the title on a dark strip. The live page stays white text, left aligned, at the site’s normal H1 size. If a Code module still shows the raw shortcode, save and reload the builder; the plugin runs the shortcode when Divi leaves `[refuge_hero_title]` or `&#91;refuge_hero_title&#93;` in the module. The published page always renders it.
5. Open **Refuge Customizer → Our Programs**. Edit each card’s title, description, badge text, badge on/off, CTA label, and CTA URL. The two “NOW” badges default off; “COMING SOON” defaults on. Default buttons read Volunteer, Learn More, and Learn More. **Show in WordPress and Divi admin preview** stays on.
6. Open **Refuge Customizer → Section Titles**. Create as many titles as you need. Each has an admin label, a **slug**, headline (wrap underlined words in `{{YOU}}`), optional supporting sentence, font, color, size, underline color, and left stars / right shine toggles. Shortcode for a slug of `join_our_work`: `[refuge_section_title_join_our_work]`. You can also use `[refuge_section_title id="join_our_work"]`.
7. Open **Refuge Customizer → Join Path**. Edit each step’s heading, tag text, **Show tag** on/off, description, link label, and link URL. Step numbers are never shown. Shortcode: `[refuge_join_path]`.
8. In a Divi **Code** module, use:

```
[refuge_hero_title]
```

Replace any old `[harvest_story]` shortcode with:

```
[close_the_gap_animation]
```

For the graphical program cards (replace the Divi white cards), use:

```
[refuge_our_programs]
```

For a page headline (separate from the path), use the shortcode shown on the Section Titles admin page, for example:

```
[refuge_section_title_join_our_work]
```

For the winding how-you-can-help path, use:

```
[refuge_join_path]
```

9. Save the page. If cache is on, purge it and hard-refresh the live page. If Refuge Customizer is already active, you do not need to activate it again. Leave Divi’s sticky option off on the Code module that holds the Close the Gap shortcode. Divi sticky fights the plugin’s own sticky scroll.
10. Forminator forms, including the Contact page form, use the Refuge field and button styles when this plugin and Forminator are both active. No shortcode is required. After a deploy, purge cache and hard-refresh. If a form still looks like the Forminator default, confirm Refuge Customizer is active. The stylesheet is `assets/css/forminator.css`. If a cache or another stylesheet still wins, paste those rules in **Divi → Theme Options → Custom CSS**, or in the form’s Forminator Appearance custom CSS, and keep every selector under `.forminator-custom-form`.

On the last part of the scroll the circle slides left and gets smaller, and the brown stats bar rises toward it. On a wide screen that rest has 40px above the circle and 40px between the circle and the bar. The next section stays flush under the bar. On a phone the circle, the closing text, and the stats bar close into a short stack, and the page keeps scrolling. Finishing that stack keeps the last painted frame in place, so the circle and the bar do not shift and the page does not jump down to the next sections. After that ending has played once, scrolling does not replay it. To turn the lock off, set `LOCK_FINAL_FRAME` to `false` at the top of `assets/js/close-the-gap.js`, deploy that file, purge cache, and refresh.

## If the plugin is not in the list yet

Upload the `refuge-customizer` folder to `wp-content/plugins/refuge-customizer/` so `refuge-customizer.php` is in that folder, then activate **Refuge Customizer**.
