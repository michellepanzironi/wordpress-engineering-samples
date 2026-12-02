# Responsive Editorial Navigation

**Technologies:** PHP, JavaScript, WordPress Menu APIs, CSS Grid, SCSS

## Overview

I developed a responsive navigation architecture for a digital publishing website that required more flexibility than a conventional hierarchical navigation menu.

The implementation supports distinct desktop mega-menu and mobile drill-down experiences while allowing editorial teams to configure navigation content through native WordPress menus.

This sample includes two representative panels: a conventional editorial panel and an events panel whose content changes according to event state.

## My Contributions

- Developed the original desktop mega-menu architecture.
- Implemented the initial mobile navigation views.
- Developed PHP helpers to retrieve and normalize WordPress menu data.
- Implemented state-dependent navigation content and editorial article queries.
- Developed responsive layouts for different navigation panel configurations.
- Extended the navigation architecture to give editors greater control over menu content.

## Architecture & Technical Decisions

- **Data-driven navigation:** WordPress menu locations provide configurable navigation data rather than requiring editorial links to be hard-coded into templates.
- **Data normalization:** Shared PHP helpers transform menu items into structured data that can be consumed by presentation templates.
- **State-dependent content:** The events panel supports different content configurations for default, upcoming, and live-event states.
- **Responsive architecture:** Desktop and mobile templates provide distinct interaction patterns while sharing the underlying data layer.
- **Separation of concerns:** PHP handles content retrieval and normalization, JavaScript manages interaction, and SCSS controls responsive presentation.
- **Accessible navigation:** Mobile navigation incorporates keyboard focus management, focus containment, Escape-key dismissal, focus restoration, and synchronized ARIA states. Hidden navigation content is excluded from keyboard interaction.

## Why I Selected This Sample

This implementation reflects my interest in building flexible systems that accommodate complex business and editorial requirements without unnecessarily complicating the administrative experience.

The most interesting challenge was balancing editorial configurability with distinct desktop and mobile design requirements, while avoiding duplication of the underlying content retrieval logic.

It demonstrates my ability to work across CMS architecture, backend data preparation, frontend interaction, and responsive design.

## Source Code

| File | Purpose |
|---|---|
| [`navigation-data.php`](./src/php/navigation-data.php) | Menu normalization, editorial queries, and state-dependent content |
| [`mega-menu.js`](./src/js/mega-menu.js) | Desktop navigation interaction |
| [`mobile-nav.js`](./src/js/mobile-nav.js) | Mobile navigation state and interaction |
| [`desktop.php`](./src/php/desktop.php) | Desktop panel structure |
| [`mobile.php`](./src/php/mobile.php) | Mobile navigation structure |
| [`panels/`](./src/php/panels/) | Editorial and events presentation templates |
| [`styles/`](./src/styles/) | Responsive navigation styles |

## Integration Notes

This sample retains two representative panels from a larger navigation system. The events panel has been generalized from its original editorial context, and the mobile wrapper has been simplified for presentation.

The implementation relies on configured WordPress menu locations, an external event-state provider, shared theme helpers, and existing design tokens.

The mobile navigation includes subsequent contributions from other developers. The portfolio version also incorporates refinements to keyboard interaction and accessibility.