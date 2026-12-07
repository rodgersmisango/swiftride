<?php
require 'config.php';
$from = trim($_GET['from'] ?? ''); $to = trim($_GET['to'] ?? '');
$date = trim($_GET['date'] ?? (new DateTimeImmutable('tomorrow', new DateTimeZone('Africa/Nairobi')))->format('Y-m-d'));
if (!valid_date_ymd($date)) show_error_page('Please enter a valid travel date.');
$today = date('Y-m-d');
if ($date < $today) show_error_page('You cannot search for or book a trip in the past. Select today or a future date.');
if ($from !== '' && $to !== '' && strcasecmp($from, $to) === 0) show_error_page('Departure and destination towns must be different.');
$sql = "SELECT t.*,b.registration_number,b.bus_type,b.capacity,r.origin,r.destination FROM trips t JOIN buses b ON t.bus_id=b.bus_id JOIN routes r ON t.route_id=r.route_id WHERE t.travel_date >= CURDATE() AND (t.travel_date > CURDATE() OR t.departure_time > CURTIME())";
$params=[];
if ($from !== '') { $sql .= ' AND r.origin=?'; $params[]=$from; }
if ($to !== '') { $sql .= ' AND r.destination=?'; $params[]=$to; }
$sql .= ' AND t.travel_date=? ORDER BY t.departure_time'; $params[]=$date;
$st=$pdo->prepare($sql); $st->execute($params); $trips=$st->fetchAll();
function booked_seats($pdo,$tripId) { $s=$pdo->prepare("SELECT p.seat_number FROM passengers p JOIN bookings b ON p.booking_id=b.booking_id WHERE b.trip_id=? AND b.status='Confirmed'"); $s->execute([$tripId]); return array_map('intval',array_column($s->fetchAll(),'seat_number')); }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Book Ticket</title><link rel="stylesheet" href="style.css"></head><body>
<header><div class="logo">Swift<span>Ride</span> Transport</div><nav><a href="index.php">Home</a><a href="book.php">Book Ticket</a><a href="admin.php">Reports</a></nav></header>
<main class="container"><h1>Book Your Ticket</h1><form action="book.php" method="get" class="searchbar"><label>Travel date<input type="date" name="date" min="<?=h($today)?>" value="<?=h($date)?>" required></label><input type="hidden" name="from" value="<?=h($from)?>"><input type="hidden" name="to" value="<?=h($to)?>"><button class="btn">Refresh trips</button></form>
<?php if(!$trips):?><div class="notice">No available trips were found for this route and date. Choose another date or route.</div><?php endif;?>
<?php foreach($trips as $t): $taken=booked_seats($pdo,$t['trip_id']); $remaining=max(0,(int)$t['capacity']-count($taken)); ?>
<div class="trip card"><h2><?=h($t['origin'])?> → <?=h($t['destination'])?></h2>
<p>Bus: <?=h($t['registration_number'])?> | <?=h($t['bus_type'])?> | Date: <?=h($t['travel_date'])?> | Departure: <?=h(date('h:i A',strtotime($t['departure_time'])))?> | Fare: KSh <?=number_format((float)$t['fare'],2)?> | Seats left: <?=$remaining?></p>
<?php if($remaining<=0):?><div class="notice">This bus is fully booked.</div><?php else:?>
<form action="save_booking.php" method="post" autocomplete="on">
<input type="hidden" name="csrf_token" value="<?=h($_SESSION['csrf_token'])?>"><input type="hidden" name="trip_id" value="<?=(int)$t['trip_id']?>">
<div class="grid"><label>Passenger Name<input name="name" minlength="2" maxlength="100" pattern="[A-Za-zÀ-ÿ .'-]{2,100}" title="Enter a name using letters, spaces, apostrophes, dots or hyphens." required></label>
<label>Kenyan Phone<input name="phone" type="tel" minlength="10" maxlength="16" pattern="[0-9+() -]{10,16}" placeholder="0712345678" title="Use a Kenyan number such as 0712345678 or +254712345678." required></label>
<label>Email<input type="email" name="email" maxlength="100" required></label>
<label>Payment Method<select name="payment_method" required><option value="">Choose method</option><option value="M-PESA">M-PESA (simulated)</option><option value="Cash">Cash</option><option value="Card">Card (simulated)</option></select></label></div>
<h3>Select Seat</h3><div class="seats"><?php for($s=1;$s<=(int)$t['capacity'];$s++):$x=in_array($s,$taken,true);?><label class="seat <?=$x?'taken':''?>"><input type="radio" name="seat" value="<?=$s?>" <?=$x?'disabled':''?> required><?=$s?></label><?php endfor;?></div>
<button class="btn">Confirm Booking</button></form><?php endif;?></div><?php endforeach;?></main><footer>© <?=date('Y')?> SwiftRide Transport</footer></body></html>
