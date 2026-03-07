<?php

require_once __DIR__."/../interfaces/Bookable.php";

class Booking implements Bookable{

private $conn;

public function __construct($db){

$this->conn=$db;

}

public function createBooking($user,$room,$start,$end){

$price_per_hour=100000;

$start_time=strtotime($start);
$end_time=strtotime($end);

$hours=($end_time-$start_time)/3600;

$total_price=$hours*$price_per_hour;

$query="INSERT INTO bookings
(user_id,room_id,start_time,end_time,total_price)
VALUES (?,?,?,?,?)";

$stmt=$this->conn->prepare($query);

return $stmt->execute([
$user,
$room,
$start,
$end,
$total_price
]);

}

}