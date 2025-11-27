<?php
// session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    

   
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Select Login Role</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e9ecef;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .box {
            background: #fff;
            padding: 25px;
            width: 320px;
            border-radius: 8px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        select, button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            border-radius: 5px;
            border: 1px solid #555;
            font-size: 16px;
        }
        button {
            background: #007bff;
            color: white;
            cursor: pointer;
            border: none;
        }
        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<div class="form">
    <h3>Choose Your Role</h3>
    <form method="POST">
       <input type="text" name="uname" placeholder="Enter Username">
       <input type="password" name="password" id="pword" placeholder="Enter Password">
        <button type="submit">Login</button>
    </form>
</div>

<?php 
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "users";

$conn = new mysqli($servername,$username,$password,$dbname);

if(!$conn){
    echo "not connected";

}
else{
    echo "connected ";
}

 $user = $_POST['uname'];
 $pass = $_POST["password"];

$stmt = $conn->prepare("INSERT INTO persons (uname, password ) VALUES (?, ?)");
$stmt->bind_param("ss" ,$user ,$pass);


 
//  $stmt = $conn->prepare("INSERT INTO persons (uname, password) VALUES (?, ?)");
//     $stmt->bind_param("ss", $user, $pass);

// $query = "insert INTO persons VALUES ($user , $pass) ";
// mysqli_query($conn,$query);
$stmt->execute();

?>

</body>
</html>
