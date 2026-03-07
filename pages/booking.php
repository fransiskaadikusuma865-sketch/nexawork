<?php
session_start();

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
}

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

<title>Booking Room</title>

<style>

body{
font-family:Arial;
background:#f5f5f5;
margin:0;
padding:0;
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

.table-box{
background:white;
padding:40px;
border-radius:0 0 10px 10px;
box-shadow:0px 0px 10px rgba(0,0,0,0.1);
}

table{
width:100%;
border-spacing:15px;
}

.label{
background:#c8a27c;
padding:15px;
border-radius:50px;
text-align:center;
font-weight:bold;
}

.input-box{
background:white;
padding:10px;
border-radius:50px;
box-shadow:0px 0px 5px rgba(0,0,0,0.1);
}

input,select{
width:100%;
border:none;
outline:none;
font-size:16px;
background:transparent;
padding:8px;
}

button{
width:200px;
padding:15px;
border:none;
border-radius:50px;
background:#4b2e2e;
color:white;
font-size:16px;
cursor:pointer;
margin-top:20px;
}

button:hover{
background:#6a4242;
}

.center{
text-align:center;
}

</style>

</head>

<body>

<div class="container">

<div class="header">
Booking Room
</div>

<div class="table-box">

<form method="POST">

<table>

<tr>
<td class="label">User ID</td>

<td class="input-box">

<input type="text" value="<?php echo $_SESSION['user_id']; ?>" readonly>

</td>
</tr>

<tr>

<td class="label">Room</td>

<td class="input-box">

<select name="room_id">

<?php foreach($rooms as $room){ ?>

<option value="<?php echo $room['id']; ?>">

<?php echo $room['room_name']; ?>

</option>

<?php } ?>

</select>

</td>

</tr>

<tr>

<td class="label">Start Time</td>

<td class="input-box">

<input type="datetime-local" name="start_time" required>

</td>

</tr>

<tr>

<td class="label">End Time</td>

<td class="input-box">

<input type="datetime-local" name="end_time" required>

</td>

</tr>

<tr>

<td class="label">Total Price</td>

<td class="input-box">

<input type="text" value="100000 / hour" readonly>

</td>

</tr>

</table>

<div class="center">

<button type="submit">
Submit Booking
</button>

</div>

</form>

</div>

</div>

</body>
</html>