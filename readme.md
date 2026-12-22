# ExtraNavigation 1.0.0

Create additional navigation elements. Extension for Yellow. Developed by Steffen Schultz.

<p align="center"><img src="screenshot.png" alt="Screenshot" /></p>

## How to install an extension

[Download ZIP file](https://github.com/schulle4u/yellow-extranavigation/archive/refs/heads/main.zip) and copy it into your `system/extensions` folder. [Learn more about extensions](https://github.com/annaesvensson/yellow-update).

## How to create navigation elements

Create an `extranavigation` general block, and use `#my-id` for the aria label. 

The main purpose of this extension is to improve accessibility. It can be used to add extra navigation menus to your pages by using unordered lists. An example style sheet is available for creating a horizontal navigation bar. The accessibility of navigation elements is enhanced by adding a proper navigation role and label. 

## Examples

Example `content/shared/page-footer-default.md` with horizontal navigation bar: 

```
---
Title: Page footer
Status: shared
Extranavigation: horizontal
---
Copyright © Yellow

! {.extranavigation #footer}
! * [EMail](#)
! * [Fediverse](#)
! * [GitHub](#)
! * [Elsewhere](#)
```

Table of contents inside a navigation element: 

```
! {.extranavigation #table-of-contents}
! [toc]
```

