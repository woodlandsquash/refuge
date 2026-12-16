# Harvest Story

WordPress plugin for the Harvest of Hope scroll story used by Refuge Outreach Services.

Activate the plugin, then place `[harvest_story]` in a Divi Code module. The shortcode prints the story section. The plugin loads the stylesheet and scroll script with WordPress.

Use the shortcode once on a page.

## Install on SiteGround

### Upload from WordPress

1. Zip the `harvest-story` folder so the zip contains that folder, not the loose files inside it.
2. In WordPress admin, open **Plugins → Add New → Upload Plugin**.
3. Choose the zip, then **Install Now**.
4. Click **Activate**.

### Or upload with Site Tools

1. Open **Site Tools → Site → File Manager**.
2. Go to the site’s `wp-content/plugins/` directory (under the site root, often `public_html`).
3. Upload the `harvest-story` folder.
4. Confirm this file exists: `wp-content/plugins/harvest-story/harvest-story.php`.
5. In WordPress admin, open **Plugins** and activate **Harvest Story**.

## Add it in Divi

1. Edit the page in the Divi Builder.
2. Add a **Code** module where the story should appear.
3. Paste this, with no other HTML:

```
[harvest_story]
```

4. Save and publish the page.
5. If SiteGround Dynamic Cache or Speed Optimizer is enabled, purge the cache and reload.
