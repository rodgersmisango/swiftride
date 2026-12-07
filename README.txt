SWIFTRIDE TRANSPORT - VALIDATED PHP/MYSQL PROTOTYPE
==================================================

INSTALLATION
1. Extract the SwiftRide_Prototype folder.
2. Copy it to C:\xampp\htdocs\
3. Start Apache and MySQL in XAMPP.
4. Open http://localhost/phpmyadmin/
5. Select the Import tab and import database.sql.
   IMPORTANT: If you already have SwiftRide records you need, export/backup the
   existing swiftride database before importing or changing its schema.
6. Open http://localhost/SwiftRide_Prototype/

WHAT HAS BEEN VALIDATED
- Travel date must be a real YYYY-MM-DD date and cannot be before today.
- A trip departing today is bookable only before its departure time (Kenya time).
- Trip must exist in the database; browser-supplied fare is ignored.
- Passenger name is required and checked for sensible characters and length.
- Phone number must be a valid Kenyan mobile format (07..., 01..., 2547..., 2541...).
- Email must pass PHP email validation and database uniqueness is respected.
- Payment method must be one of M-PESA, Cash or Card.
- Seat must be an integer within the selected bus capacity.
- Already-booked seats and fully-booked buses are rejected on the server.
- Trip row is locked during booking to reduce simultaneous double-booking races.
- Booking form includes a CSRF token.
- Ticket page checks that the booking is confirmed and payment is recorded as Paid.
- Fare is read from the database, not trusted from the browser.
- Search rejects past dates and identical origin/destination towns.

DEMO DATA
Sample trips are inserted for tomorrow and the day after the date you import the
SQL file. This avoids the old fixed demo date becoming a past date.

PAYMENT / SECURITY LIMITATIONS
M-PESA and card payments are simulated only. No money is transferred and no
real payment gateway is connected. Cash and other methods are recorded as paid
for demonstration purposes. The admin report page is not protected by a login;
add authentication before using this beyond a classroom demonstration.

CONFIGURATION
Default XAMPP settings are localhost / database swiftride / user root / blank
password. Edit config.php if your MySQL credentials differ.

NOTE ABOUT EXISTING DATABASES
This SQL uses CREATE TABLE IF NOT EXISTS and does not delete existing records.
It does not automatically change an older table definition. For a clean fresh
installation, back up any needed data, then drop the old swiftride database in
phpMyAdmin and import this database.sql again.
