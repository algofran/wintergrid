# Visdat PageBuilder Plugin

This plugin provides a drag‑and‑drop landing page builder for **WinterCMS** using GridStack.js. It allows content editors to assemble pages using reusable blocks such as hero, text and image sections, and stores the resulting layouts as JSON for rendering on the frontend.

## Installation

1. Copy the `Visdat/PageBuilder` folder into your project's `plugins` directory.
2. Install the GridStack.js library. The file `assets/js/gridstack.min.js` is a placeholder; download the actual GridStack distribution from [https://github.com/gridstack/gridstack.js](https://github.com/gridstack/gridstack.js) and replace the contents of the placeholder with the minified script.
3. Run the WinterCMS migration to create the required database tables:

   ```bash
   php artisan winter:up
   ```

## Usage

### Backend

Navigate to **Landing Pages** under the **Page Builder** menu. Use the toolbar in the builder interface to add blocks to your page. Drag and resize blocks within the grid. Click **Save** to persist your layout.

### Frontend

To render a landing page, create a CMS page that includes the `pageRenderer` component:

```
title = "Landing"
url = "/landing/:slug"
layout = "default"

[pageRenderer]
slug = "{{ :slug }}"
==
{% set blocks = pageRenderer.pageData() %}
<div class="container mx-auto">
  {% for b in blocks %}
    {% partial "blocks/" ~ b.type props=b.props %}
  {% endfor %}
</div>
```

Each block type has a corresponding partial file under `partials/blocks/`. You can extend this plugin by adding your own block types and editors.

## Extending

To add new block types:

1. Create a new partial in `partials/blocks/` for the block's frontend markup.
2. Update `builder.js` to include a placeholder and any form inputs for that block type.
3. Modify the `serialize` function in `builder.js` to collect configuration from the block's inputs.

You can also implement multi‑tenancy, domain mapping and billing logic to turn this plugin into a SaaS solution.