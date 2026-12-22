# ExtraNavigation 1.0.0

Erstelle weitere Navigationselemente. Extension für Yellow. Entwickelt von Steffen Schultz.

<p align="center"><img src="screenshot.png" alt="Bildschirmfoto" /></p>

## Wie man eine Erweiterung installiert

[ZIP-Datei herunterladen](https://github.com/schulle4u/yellow-extranavigation/archive/refs/heads/main.zip) und in dein `system/extensions`-Verzeichnis kopieren. [Weitere Informationen zu Erweiterungen](https://github.com/annaesvensson/yellow-update/tree/main/readme-de.md).

## Wie man Navigationselemente erstellt

Erstelle einen generellen `extranavigation`-Block, und verwende `#meine-id` als Aria-Beschriftung. 

Der Hauptzweck dieser Erweiterung besteht darin, die Barrierefreiheit zu verbessern. Mit ihr lassen sich mithilfe von ungeordneten Listen zusätzliche Navigationsmenüs zu deinen Seiten hinzufügen. Für die Erstellung einer horizontalen Navigationsleiste steht ein Beispiel-Stylesheet zur Verfügung. Die Barrierefreiheit der Navigationselemente wird durch das Hinzufügen einer geeigneten Navigationsrolle und einer Beschriftung verbessert. 

## Beispiele

Beispiel `content/shared/page-footer-default.md` mit horizontaler Navigationsleiste: 

```
---
Title: Page footer
Status: shared
Extranavigation: horizontal
---
Copyright © Yellow

! {.extranavigation #untere}
! * [EMail](#)
! * [Fediverse](#)
! * [GitHub](#)
! * [Sonstiges](#)
```

Inhaltsverzeichnis in einem Navigationselement: 

```
! {.extranavigation #inhaltsverzeichnis}
! [toc]
```

