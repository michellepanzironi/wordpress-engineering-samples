# Progressively Enhanced Hero Carousel

**Technologies:** JavaScript, PHP, WordPress, ACF, SCSS

## Overview

I developed a responsive homepage carousel that allows editors to feature selected articles while prioritizing the visibility and loading performance of the initial story.

The implementation uses server-rendered markup and native JavaScript rather than introducing a third-party carousel dependency.

## My Contributions

- Developed the original carousel architecture and frontend interaction logic.
- Implemented pointer-based dragging and swipe gestures.
- Developed seamless wraparound transitions.
- Added configurable presentation options.
- Refined image-loading behavior to prioritize initial content.

## Architecture & Technical Decisions

- **Progressive enhancement:** PHP renders the initial active slide before JavaScript initializes the interactive carousel.
- **Seamless transitions:** Boundary clones allow the carousel to transition naturally between its first and last slides without visibly moving backward through the entire sequence.
- **Pointer interaction:** Native pointer events support dragging while distinguishing horizontal gestures from vertical page scrolling.
- **Image-loading strategy:** Image loading behavior is determined by slide position to balance initial rendering performance with subsequent transitions.
- **Accessible interaction:** The carousel supports keyboard-operable slide controls, explicit autoplay pause and resume functionality, and reduced-motion preferences. Inactive slides and boundary clones are excluded from keyboard navigation.

## Why I Selected This Sample

I selected this implementation because it demonstrates my ability to build interactive frontend functionality using native browser APIs.

The wraparound behavior was a particularly interesting technical challenge: maintaining the appearance of continuous movement while keeping the underlying slide state predictable. I also wanted to ensure that the primary editorial content did not depend on JavaScript initialization to become visible.

## Source Code

| File | Purpose |
|---|---|
| [`hero-slider.js`](./src/hero-slider.js) | Carousel state, transitions, pointer interaction, and autoplay |
| [`hero.php`](./src/hero.php) | Server-rendered slide markup and image-loading behavior |
| [`styles.scss`](./src/styles.scss) | Responsive layout and visual presentation |
| [`hero-fields.json`](./src/hero-fields.json) | ACF editorial configuration |
| [`mobile-image-field.json`](./src/mobile-image-field.json) | Mobile-specific image configuration |

## Integration Notes

The carousel integrates with WordPress, ACF, and existing theme query providers, image sizes, and design tokens.

Mobile-specific portrait image support was contributed by another developer and is retained as part of the shared implementation.
