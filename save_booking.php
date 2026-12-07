<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$token = $_POST['csrf_token'] ?? '';
if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) show_error_page('Your form session expired or is invalid. Go back, refresh the booking page and try again.');
$tripId = filter_var($_POST['trip_id'] ?? null, FILTER_VALIDATE_INT);
$name = trim($_POST['name'] ?? ''); $phoneInput = trim($_POST['phone'] ?? ''); $email = trim($_POST['email'] ?? '');
$seat = filter_var($_POST['seat'] ?? null, FILTER_VALIDATE_INT); $method = $_POST['payment_method'] ?? '';
if (!$tripId || $tripId < 1) show_error_page('Invalid trip selected. Please choose an available trip.');
if (!preg_match("/^[\\p{L}\\p{M} .'-]{2,100}$/u", $name)) show_error_page('Enter a valid passenger name (2–100 characters; letters, spaces, apostrophes, dots and hyphens only).');
$phone = valid_kenyan_phone($phoneInput);
if ($phone === false) show_error_page('Enter a valid Kenyan phone number, for example 0712345678 or +254712345678.');
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) show_error_page('Enter a valid email address (maximum 100 characters).');
$allowedMethods = ['M-PESA','Cash','Card'];
if (!in_array($method, $allowedMethods, true)) show_error_page('Select a valid payment method.');
if (!$seat || $seat < 1) show_error_page('Select a valid seat number.');
try {
    $pdo->beginTransaction();
    // Lock the trip row so two simultaneous requests cannot reserve the same seat.
    $q = $pdo->prepare('SELECT t.trip_id,t.travel_date,t.departure_time,t.fare,b.capacity FROM trips t JOIN buses b ON b.bus_id=t.bus_id WHERE t.trip_id=? FOR UPDATE');
    $q->execute([$tripId]); $trip = $q->fetch();
    if (!$trip) { $pdo->rollBack(); show_error_page('The selected trip does not exist.'); }
    $departure = new DateTimeImmutable($trip['travel_date'].' '.$trip['departure_time'], new DateTimeZone('Africa/Nairobi'));
    $now = new DateTimeImmutable('now', new DateTimeZone('Africa/Nairobi'));
    if ($departure <= $now) { $pdo->rollBack(); show_error_page('This trip has already departed or its departure time has passed. Choose a future trip.'); }
    if ($seat > (int)$trip['capacity']) { $pdo->rollBack(); show_error_page('The selected seat number is outside this bus capacity.'); }
    $check = $pdo->prepare("SELECT COUNT(*) FROM passengers p JOIN bookings b ON b.booking_id=p.booking_id WHERE b.trip_id=? AND b.status='Confirmed' AND p.seat_number=?");
    $check->execute([$tripId,$seat]);
    if ((int)$check->fetchColumn() > 0) { $pdo->rollBack(); show_error_page('That seat has just been booked. Return to the trip and select another available seat.'); }
    $check = $pdo->prepare("SELECT COUNT(*) FROM passengers p JOIN bookings b ON b.booking_id=p.booking_id WHERE b.trip_id=? AND b.status='Confirmed'");
    $check->execute([$tripId]);
    if ((int)$check->fetchColumn() >= (int)$trip['capacity']) { $pdo->rollBack(); show_error_page('This bus is now fully booked. Please select another trip.'); }
    $q=$pdo->prepare('SELECT customer_id FROM customers WHERE email=?'); $q->execute([$email]); $customerId=$q->fetchColumn();
    if ($customerId) {
        $q=$pdo->prepare('UPDATE customers SET full_name=?,phone=? WHERE customer_id=?'); $q->execute([$name,$phone,$customerId]);
    } else {
        $q=$pdo->prepare('INSERT INTO customers(full_name,phone,email,password) VALUES(?,?,?,?)');
        $q->execute([$name,$phone,$email,password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT)]); $customerId=$pdo->lastInsertId();
    }
    // Never trust a fare supplied by the browser; use the fare stored in the database.
    $fare=(float)$trip['fare'];
    if ($fare <= 0) { $pdo->rollBack(); show_error_page('This trip has an invalid fare. Contact the administrator.'); }
    $q=$pdo->prepare("INSERT INTO bookings(customer_id,trip_id,status,total_amount) VALUES(?,?,'Confirmed',?)"); $q->execute([$customerId,$tripId,$fare]); $bookingId=$pdo->lastInsertId();
    $q=$pdo->prepare('INSERT INTO passengers(booking_id,name,phone,seat_number) VALUES(?,?,?,?)'); $q->execute([$bookingId,$name,$phone,$seat]);
    $reference='SR'.date('ymdHis').$bookingId;
    // Payment is simulated for this student prototype, not an actual payment gateway.
    $q=$pdo->prepare("INSERT INTO payments(booking_id,amount,payment_method,transaction_reference,status) VALUES(?,?,?,?, 'Paid')"); $q->execute([$bookingId,$fare,$method,$reference]);
    $pdo->commit();
    header('Location: ticket.php?id='.(int)$bookingId); exit;
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('SwiftRide booking error: '.$e->getMessage());
    show_error_page('The booking could not be saved. Please try again. If the problem continues, contact the administrator.');
}
