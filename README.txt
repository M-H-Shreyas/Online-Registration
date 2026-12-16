ONLINE APPLICATION / REGISTRATION FORM
=======================================

TECHNOLOGIES
- HTML5: form structure
- CSS3: responsive design and print styling
- JavaScript: input handling
- jQuery: client-side validation and interactions
- PHP: server-side validation and result display

REQUIREMENTS
- PHP 8.0 or later
- A browser
- Internet connection for the jQuery CDN and Google Fonts (the form still works without Google Fonts)

RUN LOCALLY
1. Install XAMPP (or another PHP development environment).
2. Start Apache from the XAMPP Control Panel.
3. Copy the Online-Registration folder into:
   C:\xampp\htdocs\
4. Open:
   http://localhost/Online-Registration/
5. Fill the form and click Submit application.

HOW IT WORKS
1. index.php displays the registration form.
2. script.js validates fields in the browser using JavaScript and jQuery.
3. process.php receives POST data and validates it again on the server.
4. On success, process.php safely escapes and displays the submitted details.
5. The Print application button opens the browser print dialog.

CLOUD HOSTING (PHP)
A PHP-capable hosting service is required; static hosting such as GitHub Pages
cannot execute PHP.

Suggested deployment route:
1. Create an account with a PHP hosting provider that supports PHP 8+ and file
   uploads (for example, InfinityFree or a paid cPanel-based host).
2. Create a hosting account and a domain/subdomain using the provider dashboard.
3. Open its File Manager or connect using the FTP details supplied by the host.
4. Upload index.php, process.php, style.css, and script.js into the website's
   document root (often named htdocs or public_html).
5. Visit the assigned domain and test a sample submission.
6. Keep PHP error display disabled on a public site.

IMPORTANT
- This is a demonstration form. It displays submitted details but does not store
  them in a database or send confirmation emails.
- Do not collect sensitive personal information on a public demo.
- For production use, add HTTPS, CSRF protection, server-side rate limiting,
  privacy notice, secure database storage, and an appropriate retention policy.
