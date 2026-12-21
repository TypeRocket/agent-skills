---
name: typerocket-v7-builder-tiles
description: Design, generate, or update the grayscale slide thumbnails for TypeRocket v7 Page Builder components. Use for builder picker cards, component thumbnail PNGs, and reusable media placeholder graphics for page section previews.
---

# Design a Page Builder tile

A tile is a small wireframe of the frontend section so editors can recognize its layout in the picker. Inspect the section view and a few existing tiles before starting. The view determines the tile's grouping and media placement.

## Match the TypeRocket tile set

- Build on a landscape **3:2** canvas. The TypeRocket.com set uses **150 × 100** and **300 × 200** PNGs. Prefer the larger size for a new tile when it fits the project's existing set. Judge the image at its actual picker size.
- Use white or near-white space, a few neutral gray tones, and clean shapes. Dark bars represent headings, thin gray lines represent text, and dark rounded pills represent buttons. The picker already shows the component title.
- Choose the simplest view of the section that distinguishes it. A split hero should show the copy on its actual side and a media rectangle on the other. A centered banner can show a few central bars and a pill. Three columns should read as three columns. Match the default layout; use separate variants only when the editor needs them.
- Reuse the same neutral media glyph across tiles that contain images. The TypeRocket.com pattern is a light gray rectangular landscape with overlapping hill shapes and a gray sun. Place it where the image actually goes. Text-only sections use the same visual language with text bars or controls.

Open the [TypeRocket.com tile examples](references/tile-gallery.md) to compare the bundled PNGs. Load a matching example from `assets/` as a visual reference if your image tool supports local files.

## Create the artwork

Reuse an existing tile when the layout matches. For a new tile, use the project's existing design assets or its available image-generation tool. With image generation, give it an existing tile as a style reference if available. Ask for one flat thumbnail at a time using the same grayscale, spacing, and media direction across the set. Review the composition and export one PNG with the correct ratio. Use the official TypeRocket library or the project artwork as reference where available. [TypeRocket thumbnail library](https://typerocket.com/Page-Builder-Component-Thumbnails.zip)

Example generation brief for a split feature:

> Create a flat grayscale UI wireframe thumbnail for a TypeRocket Page Builder picker. Use a landscape 3:2 canvas, white background, and consistent padding. On the left, show a dark title bar, two short gray lines, and a small dark button pill. On the right, use a light gray landscape placeholder with two gently overlapping hill shapes and a gray sun. Center the two columns vertically. Keep the shapes clear at 150 × 100. Use blank shapes without written labels, brand marks, photographs, gradients, or decorative effects.

## Install and check the tile

Export the selected artwork as `<registered_key>.png` and place it where the project's `urls.components` serves files. The standard root starter serves these from `wordpress/assets/components/`. TypeRocket.com uses its theme's `public/components/`. The component's default `thumbnail()` method appends the registered key and `.png` to that URL. If the project uses a custom `thumbnail()` override, follow its existing URL contract.

Open the picker and check the right component shows the tile. Compare size, padding, grayscale contrast, and visual hierarchy with nearby tiles. Check that it also reads on the selected component card and that the image request succeeds on the target WordPress installation. [Dynamic thumbnails](https://typerocket.com/docs/v7/extension-page-builder/#section-dynamic-thumbnails)
