<?php
// Calculate the next first-of-month launch in the configured server timezone.
$now=new DateTimeImmutable(); $next=$now->modify('first day of this month')->setTime(10,0); if($now >= $next) $next=$next->modify('first day of next month');
header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
echo json_encode(['departure'=>$next->format(DATE_ATOM),'timestamp'=>$next->getTimestamp()*1000,'timezone'=>$next->format('T')], JSON_THROW_ON_ERROR);
