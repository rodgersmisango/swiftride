<?php
require 'config.php';
$id=filter_var($_GET['id']??null,FILTER_VALIDATE_INT);
if (!$id || $id<1) show_error_page('Invalid ticket reference.');
$q=$pdo->prepare("SELECT b.booking_id,b.total_amount,b.status AS booking_status,p.name,p.phone,p.seat_number,t.travel_date,t.departure_time,r.origin,r.destination,bus.registration_number,pay.payment_method,pay.transaction_reference,pay.status AS payment_status FROM bookings b JOIN passengers p ON p.booking_id=b.booking_id JOIN trips t ON t.trip_id=b.trip_id JOIN routes r ON r.route_id=t.route_id JOIN buses bus ON bus.bus_id=t.bus_id LEFT JOIN payments pay ON pay.booking_id=b.booking_id WHERE b.booking_id=?");
$q->execute([$id]); $x=$q->fetch();
if (!$x) show_error_page('Booking not found.');
if ($x['booking_status']!=='Confirmed' || $x['payment_status']!=='Paid') show_error_page('This booking is not confirmed as paid. No valid ticket can be issued.');
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>SwiftRide E-Ticket</title><link rel="stylesheet" href="style.css"></head><body><div class="ticket">
<div class="tickethead"><div class="logo">Swift<span>Ride</span> Transport</div><b class="ok">✓ Booking Confirmed</b></div><h1>E-Ticket</h1><div class="ticketgrid">
<div><b>Booking ID</b><br>SR<?=str_pad((string)$x['booking_id'],6,'0',STR_PAD_LEFT)?></div><div><b>Passenger</b><br><?=h($x['name'])?></div>
<div><b>Route</b><br><?=h($x['origin'])?> → <?=h($x['destination'])?></div><div><b>Date</b><br><?=h($x['travel_date'])?></div>
<div><b>Departure</b><br><?=h(date('h:i A',strtotime($x['departure_time'])))?></div><div><b>Bus</b><br><?=h($x['registration_number'])?></div>
<div><b>Seat</b><br><?=(int)$x['seat_number']?></div><div><b>Amount</b><br>KSh <?=number_format((float)$x['total_amount'],2)?></div>
<div><b>Payment</b><br><?=h($x['payment_method'])?></div><div><b>Reference</b><br><?=h($x['transaction_reference'])?></div></div>
<p><b>Thank you for choosing SwiftRide Transport.</b></p><button class="btn" onclick="window.print()">Print Ticket</button> <a class="btn secondary" href="index.php">Home</a></div></body></html>
