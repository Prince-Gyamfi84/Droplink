  Requirements
- PHP  MySQL
- MySQL  
- Apache (XAMPP recommended)
- Modern browser


 2. Installation with XAMPP
1. Extract the `DropLink` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open `http://localhost/phpmyadmin`.
4. Import `database/droplink.sql`.
5. Open `config/database.php` and confirm:
   - host: `localhost`
   - database: `droplink`
   - username: `root`
   - password: empty (XAMPP default; change if yours differs).
6. Visit `http://localhost/DropLink/`.

 3. Demo accounts
The SQL file seeds these accounts. Change passwords after first login.
- Admin: `admin@droplink.test` / `password`
- Rider: `rider@droplink.test` / `password`
- Customer: `customer@droplink.test` / `password`

The seed password is hashed with PHP `password_hash()` using bcrypt.

 4. Main workflow
1. Register a customer account or use the demo customer.
2. Sign in and submit a delivery request.
3. Admin signs in and assigns an available rider.
4. Rider signs in and updates the job status.
5. Customer checks the tracking page using the delivery tracking code.

 5. Paystack test-mode integration
The app includes Paystack test-mode transaction initialization and server-side verification in `public/payment.php` and `public/payment_callback.php`. It requires test credentials, internet access and PHP cURL.
1. Create a Paystack test account and copy the **test** public and secret keys.
2. Set `PAYSTACK_PUBLIC_KEY` and `PAYSTACK_SECRET_KEY` as environment variables in your PHP/Apache environment.
3. Never commit secret keys to GitHub. Ensure PHP cURL is enabled and update the callback URL if your local project path differs.
4. Without test keys, demonstrate the delivery workflow and explain the payment configuration boundary; do not claim a payment succeeded.

 6. Security notes
- Passwords use `password_hash()` / `password_verify()`.
- Database access uses PDO prepared statements.
- Session-based authentication and role checks protect pages.
- Change demo passwords, database credentials, and configure HTTPS before real deployment.
- This is an academic prototype. Do not use it to collect real customer payments or sensitive personal information without a security review.

 7. Automated test
Run from the project root:
```bash
php tests/run_tests.php
```
This checks tracking-code generation, allowed status transitions, and role access rules without requiring a database connection.

 8. Suggested GitHub workflow
Each member should:
- Create their own GitHub account and accept the repository invitation.
- Clone the repository.
- Work on a separate feature branch.
- Commit using their own GitHub account and meaningful messages.
- Open a pull request for review.
- Never share passwords or commit API keys.

 9. Project deliverables
See `docs/` for SRS, design document, UML, test plan/results, risk register, sprint plan, presentation outline, demo script, and individual reflection template.


 Clean local URL
The project includes a root `.htaccess` rewrite so the application can be opened at
`http://localhost/DropLink/` without typing `/public/`. Apache's `mod_rewrite` must be enabled
(the default in standard XAMPP installations). Keep the `public` folder in place.
