# Automatisierte Prüffälle – flz_ui_components

Generiert aus `tests/acceptance/cases.php` (alleinige Quelle der Wahrheit).
Nicht manuell editieren; regenerieren mit `php scripts/acceptance/generate-docs.php`
aus dem Workspace `tagore-plugins`.

Automatisierte Ausführung in der lokalen DDEV-Instanz `tagore-local`:

```bash
cd ../tagore-local && bash ../tagore-plugins/scripts/check-acceptance --only flz_ui_components
```

Alle Fälle verwenden ausschließlich synthetische Daten und räumen ihre
Artefakte nach dem Lauf wieder auf.


## Renderer

| ID | Prüfschritte | Erwartetes Ergebnis | Manuelles Ergebnis |
|---|---|---|---|
| UIC-01 | Notice über den Renderer erzeugen und prüfen. | Die Notice enthält Meldung und Rolle=status; HTML ist gefiltert. | [ ] erfolgreich [ ] nicht erfolgreich [ ] nicht geprüft |
| UIC-02 | Textfeld mit Label und Wert rendern. | Label und Wert erscheinen; Sonderzeichen im Wert sind escaped. | [ ] erfolgreich [ ] nicht erfolgreich [ ] nicht geprüft |

## Kses

| ID | Prüfschritte | Erwartetes Ergebnis | Manuelles Ergebnis |
|---|---|---|---|
| UIC-03 | HTML mit erlaubtem und unerlaubtem Markup filtern. | Erlaubte Tags bleiben; script und onclick werden entfernt. | [ ] erfolgreich [ ] nicht erfolgreich [ ] nicht geprüft |

## Validierung

| ID | Prüfschritte | Erwartetes Ergebnis | Manuelles Ergebnis |
|---|---|---|---|
| UIC-04 | Gültige und ungültige Eingaben gegen ein Schema validieren. | Gültige Eingabe: ok. Fehlende Pflicht und ungültige E-Mail: Fehler mit Feldbezug. | [ ] erfolgreich [ ] nicht erfolgreich [ ] nicht geprüft |

## Shortcode-Blöcke

| ID | Prüfschritte | Erwartetes Ergebnis | Manuelles Ergebnis |
|---|---|---|---|
| UIC-05 | Test-Block registrieren; flzlib_ui_render_shortcode_block mit Attributen aufrufen. | Block ist in der Registry; Rendering erzeugt Shortcode-Ausgabe mit Attributen. | [ ] erfolgreich [ ] nicht erfolgreich [ ] nicht geprüft |

## Admin-Guard

| ID | Prüfschritte | Erwartetes Ergebnis | Manuelles Ergebnis |
|---|---|---|---|
| UIC-06 | Guard als Subscriber (wp_die) und als Admin ohne POST (ok) prüfen. | Subscriber wird per wp_die abgewiesen; Admin-GET ohne POST passiert. | [ ] erfolgreich [ ] nicht erfolgreich [ ] nicht geprüft |

## Formatierung

| ID | Prüfschritte | Erwartetes Ergebnis | Manuelles Ergebnis |
|---|---|---|---|
| UIC-07 | flzlib_ui_format_date mit gültigem und ungültigem Wert aufrufen. | Gültiges Datum wird als TT.MM.JJ ausgegeben; ungültiger Wert liefert Fallback. | [ ] erfolgreich [ ] nicht erfolgreich [ ] nicht geprüft |
