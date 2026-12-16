# Roadmap: flzlib_ui_components

## Prüfstatus

**Funktionsstand 0.2.0 ohne offene P0-/P1-Befunde; Release-Gate in
Übernahmephase 2 blockiert.** Renderer,
Validator, Admin-Demo, dynamische Shortcode-Blöcke, Select-Felder,
bedarfsgesteuerte Assets und CSP-freundliche Bestätigungen werden durch
CLI-Smokes abgesichert. Die drei Fachverbraucher registrieren die Assets vor
ihren eigenen Styles und laden sie nur auf passenden Requests. Demo-Werte
verwenden ausschließlich reservierte Beispieldaten. PR-/Main-CI,
branchgleiche Verbrauchertests und die Ratschen von 54,34 Prozent PHP sowie
54,05 Prozent JavaScript sind remote enforced; Ziel bleiben je 85 Prozent.
Der reproduzierbare ZIP-Builder ist konfiguriert. Vor einem Tag fehlen die
ausgefüllte Browser-/Accessibility-Abnahme sowie Installation und Rückbau aus
dem exakten Artefakt. Das Protokoll liegt unter `docs/manual-acceptance.md`.

## P1

1. **Erledigt:** Öffentliche Renderer-, Validator-, Block- und Assetverträge
   sind über Versionskonstante, API-Dokumentation und Komponenten-Smokes
   nachvollziehbar. 0.2.0 kennzeichnet die geänderte Asset-/Event-Grenze.
2. **Erledigt:** Sicherheits-Contract-Tests decken frei übergebene
   Eventattribute, Bestätigungsbuttons und zentrale Renderer-Kontexte ab.
3. **Erledigt:** Assets werden registriert und erst durch tatsächliche
   Komponentenverwendung oder explizites Early-Enqueue der Verbraucher geladen.

## P2

1. **Erledigt:** Inline-`onclick`/`window.confirm` wurde durch delegierte
   Handler und `data-flz-ui-confirm` ersetzt; `on*`-Attribute werden verworfen.
2. **Erledigt:** JavaScript-Vertragstests prüfen Fokusfalle und Escape im
   Floating Panel, dynamische Matrixzeilen, bearbeitbare Zeilen sowie
   Block-Inspector-Werte und -Optionen.
3. Alle nutzersichtbaren Preset-, Fehler- und Demotexte über
   `flz-ui-components` übersetzbar machen; Editor-Script-Übersetzungen laden.
4. Semantik, Tastaturführung, Screenreader-Namen, Kontrast und Responsive-
   Verhalten der Komponentenbibliothek in einem echten Browser dokumentiert
   prüfen. Diese visuelle Abnahme ist die verbleibende Release-Nachweislücke.

## P3

1. API-Referenz aus ausführbaren Beispielen/Tests ableiten und veraltete
   Beispiele automatisiert erkennen.
2. CSS-/JS-Build- und Größenbudget sowie Coverage für den Shared-Vertrag als
   CI-Gate definieren.
