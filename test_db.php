<?php
$c = new mysqli('localhost', 'root', '', 'salon_bookings');
if ($c->connect_error) die('FAIL');
$r = $c->query("DESCRIBE contact_messages");
if (!$r) die('NOT_FOUND');
while($row = $r->fetch_assoc()) {
    print_r($row);
}
?>
