<?php
require 'config.php';
$routes = $pdo->query('SELECT * FROM routes ORDER BY origin,destination')->fetchAll();
$tomorrow = (new DateTimeImmutable('tomorrow', new DateTimeZone('Africa/Nairobi')))->format('Y-m-d');
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>SwiftRide Transport</title><link rel="stylesheet" href="style.css"></head><body>
<header><div class="logo">Swift<span>Ride</span> Transport</div><nav><a href="index.php">Home</a><a href="book.php">Book Ticket</a><a href="admin.php">Reports</a></nav></header>
<section class="hero"><div><h1>Book Your Journey with <span>SwiftRide</span></h1><p>Safe • Reliable • Affordable</p><a class="btn" href="book.php">Book Ticket</a></div></section>
<section class="card"><h2>Search a Trip</h2><form action="book.php" method="get" class="grid" onsubmit="return validateRoute()">
<label>From<select id="from" name="from" required><option value="">Select town</option><?php foreach($routes as $r): ?><option value="<?=h($r['origin'])?>"><?=h($r['origin'])?></option><?php endforeach;?></select></label>
<label>To<select id="to" name="to" required><option value="">Select town</option><?php foreach($routes as $r): ?><option value="<?=h($r['destination'])?>"><?=h($r['destination'])?></option><?php endforeach;?></select></label>
<label>Travel Date<input type="date" name="date" min="<?=h(date('Y-m-d'))?>" value="<?=h($tomorrow)?>" required></label>
<button class="btn">Search Bus</button></form><p id="route-error" class="field-error" aria-live="polite"></p></section>
<section class="features"><div><h3>Online Booking</h3><p>Reserve seats online.</p></div><div><h3>Electronic Ticket</h3><p>Get instant confirmation.</p></div><div><h3>Real-time Records</h3><p>Monitor bookings and revenue.</p></div></section>
<footer>© <?=date('Y')?> SwiftRide Transport</footer>
<script>function validateRoute(){const a=document.getElementById('from').value,b=document.getElementById('to').value;if(a&&b&&a===b){document.getElementById('route-error').textContent='Departure and destination towns must be different.';return false;}return true;}</script>
</body></html>
