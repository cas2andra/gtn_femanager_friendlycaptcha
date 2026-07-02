# GTN Femanager FriendlyCaptcha

Adds support for FriendlyCaptcha to femanager registration forms.

## Features

- Adds FriendlyCaptcha widget to the registration form
- Server-side validation via PSR-14 EventListener
- No changes required in the femanager PHP code
- Overrides only the `SubmitCreate` partial

## Requirements

- TYPO3 13.4
- femanager 13.3.x
- friendlycaptcha_official 2.3.x

## Installation

1. Copy the extension to

   ```
   typo3conf/ext/gtn_femanager_friendlycaptcha
   ```

2. Install the extension.

3. Include the static TypoScript

   ```
   GTN - femanager FriendlyCaptcha
   ```

4. Configure `friendlycaptcha_official`.

## Notes

This extension assumes that the FriendlyCaptcha extension is already configured and working.

## Changelog

### 1.0.0

- Initial release

## License

GPL-2.0-or-later

## Author

GTN Solutions
https://www.gtn-solutions.com

## Technical Details

### Overridden partials

- Resources/Private/Partials/Fields/SubmitCreate.html

### Registered EventListeners

- BeforeUserCreateEvent