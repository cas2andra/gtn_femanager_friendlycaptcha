# GTN Friendly Captcha 0.3.0

Angepasst für TYPO3 13.4 (Ziel: 13.4.32), Powermail 13.3.0 und PHP 8.2–8.4.
Die vorhandene Friendly-Captcha-v1-Anwendung, deren Sitekey und API-Key sowie das Widget 0.9.1 bleiben verwendbar. Dies ist keine Migration auf Friendly Captcha v2.

## Installation ohne SSH

1. Den bisherigen Ordner `typo3conf/ext/gtn_friendlycaptcha` vollständig sichern, außerhalb des Extension-Verzeichnisses.
2. Den Ordner durch `gtn_friendlycaptcha` aus dem ZIP ersetzen. Nicht lediglich über alte Dateien kopieren: zwei ungenutzte Altklassen wurden entfernt.
3. Falls die Powermail-Diagnosedatei noch installiert ist: `powermail/Classes/Domain/Validator/AbstractValidator.php` auf die originale Datei aus Powermail 13.3.0 zurücksetzen. Powermail selbst benötigt keinen Patch.
4. Im TYPO3-Backend unter Wartung alle Caches leeren, damit insbesondere der Dependency-Injection-Container neu gebaut wird. Falls erforderlich, PHP-FPM über das Hosting-Panel neu starten (OPcache).
5. Das statische TypoScript „GTN friendly capcha configuration (after Powermail Template)“ weiterhin nach Powermail einbinden. Vorhandene Konstanten beibehalten:

```typoscript
plugin.gtn_friendlycaptcha.apiKey = DEIN_BISHERIGER_API_KEY
plugin.gtn_friendlycaptcha.siteKey = DEIN_BISHERIGER_SITE_KEY
```

Der Feldtyp bleibt `gtnFriendlyCaptcha`; bestehende Formulare müssen nicht neu angelegt werden. Die Erweiterung enthält keine echten Zugangsdaten.

## Behobene Fehler

- Der globale Event-Listener greift nicht mehr auf die uninitialisierte FlexForm des Powermail-CustomValidators zu. Genau dieser Aufruf verursachte den protokollierten Fehler in AbstractValidator.php:103.
- Formulare ohne Friendly-Captcha-Feld werden sofort unverändert zurückgegeben, auch ohne Captcha-Konfiguration.
- Einstellungen werden erst während der Validierung geladen, nicht im Service-Konstruktor.
- Die tatsächliche Extbase-Action wird aus dem Request gelesen; die alte GET-Prüfung auf `checkConfirmation` entfällt.
- Captcha-Felder werden aus der Formulardefinition gelesen. Entfernte bzw. fehlende Antworten werden abgewiesen.
- Fehlerhafte API-Antworten, Verbindungsfehler und fehlende Konfiguration ergeben einen Validierungsfehler. Secrets und Tokens werden nicht ausgegeben.
- TYPO3 RequestFactory, Autoload-Metadaten, Service-Konfiguration und automatisch geladenes page.tsconfig für TYPO3 13 ergänzt.
- Ungenutzter alter Signal/Slot-Validator mit Debug-Ausgabe und `exit` sowie unregistrierter alter DataHandler-Hook entfernt.

## Ablauf mit Bestätigungsseite und Double-Opt-in

Auf der Bestätigungsseite wird zunächst nur eine vorhandene Lösung verlangt. Erst beim endgültigen `create` wird sie an Friendly Captcha gesendet. Damit wird der einmal verwendbare Token nicht vorzeitig verbraucht. Das Powermail-Standardtemplate reicht alle Antworten als Hidden Fields weiter; eigene Confirmation-Templates müssen dies ebenfalls tun.

Beim Double-Opt-in wird ein bereits gespeicherter Datensatz nur mit einem gültigen Powermail-Hash von einer erneuten Captcha-Prüfung ausgenommen. Ein fehlender oder ungültiger Hash ermöglicht keine Umgehung.

Nach langer Wartezeit auf der Bestätigungsseite oder nach einer fehlgeschlagenen Übermittlung kann eine neue Captcha-Lösung nötig sein. Dann zum Formular zurückgehen bzw. neu laden und erneut lösen.

## Validierung

PHP-8.3-Syntaxprüfung und 19 automatisierte Regressionstests mit simulierten TYPO3-/Powermail-/HTTP-Abhängigkeiten bestanden. Der Test kann mit `php Tests/Regression.php` ohne laufendes TYPO3 ausgeführt werden.

Geprüft wurden insbesondere: Formular ohne Captcha, gültiger/ungültiger/fehlender Token, Array statt Token, Bestätigungsseite, fehlende Einstellungen, HTTP-Fehler, ungültiges JSON, Netzwerkfehler und Double-Opt-in-Hash.

Kein vollständiger TYPO3-Integrationstest und kein Live-Aufruf mit euren Friendly-Captcha-Zugangsdaten durchgeführt. Vor Freigabe auf der Testseite prüfen:

- Formular ohne Captcha lässt sich absenden.
- Formular mit Captcha akzeptiert eine gültige Lösung und lehnt eine fehlende/ungültige Lösung ab.
- Formular mit Bestätigungsseite funktioniert bis zum endgültigen Versand.
- Double-Opt-in, sofern verwendet, funktioniert beim Klick auf den Bestätigungslink.
- AJAX-Versand und eine erneute Eingabe nach Validierungsfehlern funktionieren mit euren Templates.

## Quellen

- https://github.com/in2code-de/powermail/tree/13.3.0
- https://github.com/TYPO3/typo3/blob/v13.4.32/typo3/sysext/extbase/Classes/Validation/Validator/AbstractValidator.php
- https://developer.friendlycaptcha.com/docs/v1/api
