# Configurable Gutenberg Content Block

**Technologies:** React, JSX, JavaScript, PHP, WordPress REST API, Gutenberg, SCSS

## Overview

I developed a configurable Gutenberg block to give editorial teams greater control over how content is selected and presented throughout a digital publishing website.

Rather than requiring separate components for different content sources and layouts, the block provides a reusable interface through which editors can select articles by category, tag, or manual selection, customize their ordering, and control their presentation.

## My Contributions

- Developed the Gutenberg editor interface and configurable block attributes.
- Implemented category, tag, and manual post selection.
- Built asynchronous post search and manual ordering functionality.
- Extended the server-side rendering logic to support multiple content sources and layouts.
- Integrated the block with existing article query and presentation components.

## Architecture & Technical Decisions

- **Separation of concerns:** Editor configuration, query construction, and frontend presentation remain separate, allowing the block to reuse existing theme functionality.
- **Server-side rendering:** Article content is rendered in PHP rather than relying on client-side JavaScript, supporting search engine indexability.
- **Asynchronous search:** Manual post selection uses debounced REST API requests and request identifiers to prevent outdated responses from overwriting newer search results.
- **Editorial control:** Manually selected articles retain their configured order through WordPress query parameters.
- **Component reuse:** Existing presentation templates support multiple content sources without duplicating frontend markup.
- **Defensive validation:** Server-side rendering enforces the same post-count constraints as the editor, ensuring consistent behavior regardless of how block attributes are supplied.

## Why I Selected This Sample

This implementation demonstrates how I approach engineering problems that originate from editorial and business requirements. I particularly like that it combines a relatively sophisticated editor experience with a reusable, server-rendered frontend.

It reflects my experience working across React, WordPress, and PHP while designing tools that give nontechnical users greater independence.

## Source Code

| File | Purpose |
|---|---|
| [`edit.js`](./src/edit.js) | Gutenberg editor, asynchronous data retrieval, and configuration controls |
| [`render.php`](./src/render.php) | Server-side query construction and rendering |
| [`template.php`](./src/template.php) | Reusable article presentation |
| [`block.json`](./src/block.json) | Block metadata and attribute definitions |
| [`styles.scss`](./src/styles.scss) | Responsive content layouts |

## Integration Notes

The implementation uses WordPress Gutenberg packages, REST endpoints, and shared theme query helpers. The original theme's build configuration, image sizes, design tokens, and supporting helpers are not included.

The presentation layer builds on existing theme components, and the original implementation includes collaborative refinements. This sample focuses on my work developing and extending the configurable block.