<!DOCTYPE html>
<html>
<head>
<title>NexaWork Booking System</title>

<style>

body{
font-family:Arial;
background:#f5f5f5;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

.container{
width:500px;
text-align:center;
}

.header{
background:#4b2e2e;
color:white;
padding:20px;
font-size:24px;
border-radius:10px 10px 0 0;
}

.menu{
background:white;
padding:40px;
border-radius:0 0 10px 10px;
}

.btn{
display:block;
width:80%;
margin:20px auto;
padding:15px;
border-radius:50px;
border:none;
background:white;
box-shadow:0 0 10px rgba(0,0,0,0.2);
font-size:18px;
cursor:pointer;
}

.btn:hover{
background:#eee;
}

</style>

</head>

<body>

<div class="container">

<div class="header">
NexaWork Booking System
</div>

<div class="menu">

<a href="pages/services.php">
<button class="btn">View Services</button>
</a>

<a href="pages/login.php">
<button class="btn">Booking</button>
</a>

</div>

</div>

</body>
</html>