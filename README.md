# Veltroq Digital

A responsive, multi-page PHP website for Veltroq Digital, a general software house.

## Pages

- `index.php` — Home
- `services.php` — Services and capabilities
- `work.php` — Illustrative project directions
- `about.php` — About and working principles
- `contact.php` — Project enquiry form

## Run locally

With PHP installed, start the built-in development server from this directory:

```sh
php -S localhost:8000
```

Then visit <http://localhost:8000>.

## Contact form

The form uses PHP's `mail()` function. Set the `VELTROQ_CONTACT_EMAIL` environment variable to the business inbox before deploying. The default recipient is `hello@veltroqdigital.com`; replace it if your contact address is different. The hosting provider must allow outgoing PHP mail for submissions to arrive.
