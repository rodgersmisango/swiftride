<?php
require 'config.php';
$total=(int)$pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$rev=(float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE status='Paid'")->fetchColumn();
$cancel=(int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status='Cancelled'")->fetchColumn();
$rows=$pdo->query("SELECT b.booking_id,p.name,CONCAT(r.origin,' - ',r.destination) route,p.seat_number,b.total_amount,b.status,b.booking_date,t.travel_date FROM bookings b JOIN passengers p ON p.booking_id=b.booking_id JOIN trips t ON t.trip_id=b.trip_id JOIN routes r ON r.route_id=t.route_id ORDER BY b.booking_id DESC")->fetchAll();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>SwiftRide Reports</title><link rel="stylesheet" href="style.css"></head><body><header><div class="logo">Swift<span>Ride</span> Transport</div><nav><a href="index.php">Home</a><a href="book.php">Book Ticket</a><a href="admin.php">Reports</a></nav></header><main class="container"><h1>Management Dashboard</h1>
<div class="stats"><div><b><?=$total?></b><span>Total Bookings</span></div><div><b>KSh <?=number_format($rev,2)?></b><span>Recorded Revenue</span></div><div><b><?=$cancel?></b><span>Cancelled</span></div></div>
<p class="notice">Academic prototype: payment records are simulated. This dashboard is not protected by an administrator login.</p><h2>Booking Report</h2><div class="table-wrap"><table><tr><th>ID</th><th>Customer</th><th>Route</th><th>Travel Date</th><th>Seat</th><th>Amount</th><th>Status</th><th>Booked On</th></tr><?php foreach($rows as $r):?><tr><td><?=(int)$r['booking_id']?></td><td><?=h($r['name'])?></td><td><?=h($r['route'])?></td><td><?=h($r['travel_date'])?></td><td><?=(int)$r['seat_number']?></td><td>KSh <?=number_format((float)$r['total_amount'],2)?></td><td><?=h($r['status'])?></td><td><?=h($r['booking_date'])?></td></tr><?php endforeach;?></table></div></main></body></html>
