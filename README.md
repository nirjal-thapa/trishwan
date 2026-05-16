# UAReady Nepal

Restored UAReady validation system for SMTPUTF8/EAI email addresses and IDN domains.

## Run

```powershell
.tools\php-8.4.21\php.exe -S 0.0.0.0:8000 -t .
```

Open:

```text
http://127.0.0.1:8000/
```

Local network:

```text
http://10.146.89.19:8000/
```

## Pages

- Home: `/index.php`
- Live validation: `/demo.php`
- Mail clone: `/mail.php`
- Test suite: `/test.php`

## APIs

- `POST /api/validate.php`
- `POST /api/send-email.php`

Example:

```json
{"type":"email","value":"mailbox6@क्यान.संगठन"}
```

## Real Email Sending

Open `/mail.php`, enter the recipient email, expand **SMTP settings for real email delivery**, and enter a real SMTP account.

Required SMTP fields:

- SMTP host, for example `smtp.gmail.com`
- Port, usually `587`
- SMTP username
- SMTP password or app password
- From email

The system then:

1. Validates the recipient email.
2. Connects to the SMTP server.
3. Starts TLS when available.
4. Checks that the server advertises `SMTPUTF8`.
5. Sends the message with `MAIL FROM:<...> SMTPUTF8 BODY=8BITMIME`.

Without valid SMTP credentials, no app can send real mail. The app will show the exact SMTP error so you can fix the account settings.

You can also set SMTP values in `common/config.php` or environment variables:

```powershell
$env:SMTP_HOST="smtp.gmail.com"
$env:SMTP_PORT="587"
$env:SMTP_USERNAME="your@gmail.com"
$env:SMTP_PASSWORD="your-app-password"
$env:SMTP_FROM_EMAIL="your@gmail.com"
```
