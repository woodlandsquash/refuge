# Harvest Story

WordPress plugin for Refuge Outreach Services. Each scroll section is a Harvest Story. The words are edited in WordPress, then placed on a page with a shortcode.

## On staging

Staging is [erikl38.sg-host.com](https://erikl38.sg-host.com). Activate the plugin there yourself.

1. In WordPress admin, open **Plugins** and activate **Harvest Story**.
2. Open **Harvest Stories**. Activation publishes one story, Harvest of Hope, with the current scroll copy. Edit the stage title, the six circle beats (number and label), the three bottom-bar stats, the narrative heading, the narrative body, the CTA label, and the CTA URL. Update the story.
3. Add another section with **Harvest Stories → Add New**. Publish it. The slug under the name is the shortcode id. The list also shows the shortcode.
4. Edit the page in the Divi Builder, add a **Code** module, and paste:

```
[harvest_story id="harvest-of-hope"]
```

Use that story’s slug instead of `harvest-of-hope`.

If only one story is published, `[harvest_story]` uses that story.

5. Save the page. If cache is on, purge it and reload.

## If the plugin is not in the list yet

Zip the `harvest-story` folder so the zip contains that folder, then upload it under **Plugins → Add New → Upload Plugin**. Or copy the folder to `wp-content/plugins/harvest-story/` so `harvest-story.php` is at `wp-content/plugins/harvest-story/harvest-story.php`. Then activate **Harvest Story**.
