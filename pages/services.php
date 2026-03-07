<?php
require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

$query = "SELECT * FROM rooms";
$stmt = $conn->prepare($query);
$stmt->execute();

$rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>

<title>Services</title>

<style>

body{
font-family:Arial;
background:#f5f5f5;
}

.container{
width:80%;
margin:auto;
margin-top:50px;
}

.header{
background:#4b2e2e;
color:white;
padding:20px;
text-align:center;
font-size:24px;
border-radius:10px 10px 0 0;
}

table{
width:100%;
border-collapse:separate;
border-spacing:0 15px;
}

th{
background:#4b2e2e;
color:white;
padding:15px;
}

td{
background:white;
padding:20px;
text-align:center;
border-radius:50px;
box-shadow:0 0 5px rgba(0,0,0,0.1);
}

</style>

</head>

<body>

<div class="container">

<div class="header">
Available Services
</div>

<table>

<tr>
<th>ID</th>
<th>Service</th>
<th>Capacity</th>
</tr>

<?php foreach($rooms as $room){ ?>

<tr>

<td><?php echo $room['id']; ?></td>
<td><?php echo $room['room_name']; ?></td>
<td><?php echo $room['capacity']; ?> People</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>