# GTN Femanager FriendlyCaptcha

Adds support for **FriendlyCaptcha** to both **EXT:femanager** registration forms and **EXT:felogin** login forms.

This extension integrates seamlessly with the official `friendlycaptcha_official` extension and adds FriendlyCaptcha protection without modifying the TYPO3 Core or the original extensions.

---

## Features

- ✅ FriendlyCaptcha support for **EXT:femanager**
- ✅ FriendlyCaptcha support for **EXT:felogin**
- ✅ Server-side validation
- ✅ No changes required in the TYPO3 Core
- ✅ No changes required in the femanager PHP code
- ✅ Uses a PSR-14 EventListener for femanager
- ✅ Uses a TYPO3 Authentication Service for felogin
- ✅ Only overrides the required Fluid partials

---

## Requirements

- TYPO3 13.4 LTS
- femanager 13.3.x
- friendlycaptcha_official 2.3.x

---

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

4. Configure the official `friendlycaptcha_official` extension.

5. If you use **EXT:felogin**, insert the provided FriendlyCaptcha partial into your overridden `Login.html` template (see below).

No additional template changes are required for **EXT:femanager**.

---

## Configuration

### femanager

For **EXT:femanager**, this extension uses the existing configuration from the official `friendlycaptcha_official` extension.

No additional configuration is required.

### felogin

For **EXT:felogin**, the FriendlyCaptcha verification is executed through a dedicated Authentication Service.

Since the official FriendlyCaptcha configuration is not available in this authentication context, the following values must be configured in:

**Admin Tools → Settings → Extension Configuration → GTN Femanager FriendlyCaptcha**

- Site Secret Key
- Verify URL

The default Verify URL is:

```
https://global.frcapi.com/api/v2/captcha/siteverify
```

Normally only the **Site Secret Key** has to be entered.

---

## Required Fluid template changes

### femanager

No template changes are required.

The extension automatically overrides the `SubmitCreate.html` partial via TypoScript.

---

### felogin

To display the FriendlyCaptcha widget, add the following line to your overridden `Login.html` template **before the submit button**:

```html
<f:render partial="Felogin/FriendlyCaptcha" arguments="{_all}" />
```

The extension provides the required `FriendlyCaptcha.html` partial automatically.

---

## Technical Details

### Overridden partials

- Resources/Private/Partials/Fields/SubmitCreate.html
- Resources/Private/Partials/Felogin/FriendlyCaptcha.html

### Registered EventListeners

- BeforeUserCreateEvent

### Registered Authentication Services

- FeloginFriendlyCaptchaAuthService

---

## Changelog

### 1.0.0

- Initial release
- FriendlyCaptcha support for EXT:femanager
- FriendlyCaptcha support for EXT:felogin

---

## License

GPL-2.0-or-later

---

## Author

**GTN Solutions**

https://www.gtn-solutions.com