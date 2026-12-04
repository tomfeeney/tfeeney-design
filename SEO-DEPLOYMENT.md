# SEO deployment checklist

## Included in this package

- Reformatted HTML with consistent indentation.
- One semantic `<h1>` on each public page while retaining the existing visual classes.
- Unique titles and meta descriptions.
- Canonical URLs using `https://tfeeney-design.com`.
- Open Graph and X/Twitter metadata with descriptive image alt text.
- JSON-LD for the portfolio owner, website, profile page, and public case studies.
- `robots.txt` and `sitemap.xml`.
- `rel="noopener noreferrer"` on external links that open a new tab.
- The confidential Audi page remains `noindex` and is excluded from the sitemap.

## Required during deployment

1. Upload `robots.txt` and `sitemap.xml` to the site root.
2. Force one preferred host and protocol: `https://tfeeney-design.com` without `www`.
3. Install a path-preserving 301 redirect on `iguanaman.com`. An Apache example is included, but confirm the host supports `.htaccess` before using it.
4. Verify both domains in Google Search Console. After redirects are live, use Google's Change of Address workflow and submit `https://tfeeney-design.com/sitemap.xml`.
5. Add any public pages not supplied in this package to `sitemap.xml`; remove any URLs that are not actually published.
6. Test every public URL with Search Console URL Inspection and test the JSON-LD with Google's Rich Results Test or Schema Markup Validator.
7. Confirm every canonical and social image URL returns HTTP 200 over HTTPS.
8. Keep old-domain redirects active for at least one year; longer is better.

## Google Analytics 4

The portfolio pages load `js/analytics.js` with GA4 Measurement ID
`G-4YZP7P70MX`. The script ignores localhost and other preview hosts. Do not
add a second Google tag through the host or a tag manager without
removing this one, or page views may be counted twice.

After setting the real ID and deploying, check one page view and one
`contact_click` event in GA4 Realtime or DebugView. The latter records an email
link click, not a completed inquiry. A successful server-side inquiry submission
records `contact_submit` without sending form details to Analytics. Verify these
on the live domain; local
preview intentionally sends nothing. The sandbox prototypes and error pages are
excluded from this portfolio measurement.

## Inquiry form

The homepage contact form posts to `contact.php`; the host must execute PHP and
provide a working mail transport. Before publishing the form, submit one test
inquiry on the live domain and confirm it reaches `tom@tfeeney-design.com`.
Set `CONTACT_SECONDARY_EMAIL` in the host's private server environment if a
second inbox should receive a blind copy; do not put that address in HTML,
JavaScript, or public configuration. Confirm the second copy arrives as well.

## Confidential Audi page warning

The current password gate is implemented in front-end HTML/JavaScript. That hides the page visually but does **not** securely protect NDA content because the content remains in the downloaded source. Keep the `noindex` directive, but move the page behind server-side authentication or publish a sanitized public summary with no confidential assets.
