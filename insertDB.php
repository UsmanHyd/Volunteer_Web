<?php

$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$database = "volunteer";


$conn = mysqli_connect($servername, $username, $password, $database);


if($conn){
    echo("Database connected..");
}
else{
    echo("Database connection failed...");
}

// insert in DB

if(isset($_POST['submit'])){
    $fName = $_POST['firstName'];
    $lName = $_POST['lastName'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $gender = $_POST['gender'];

    $sql = "insert into volunteertab (firstName,lastName,email,password,gender) values ('$fName', '$lName', '$email', '$password', '$gender')";
    if($conn->query($sql) === TRUE){
        echo("inserted in db successfully");
    }
    else{
        echo("inserted in db failed...");
    }

}

// fetch from DB

$query = "SELECT * FROM `volunteertab`"; 
  
// FETCHING DATA FROM DATABASE 
$result = $conn->query($query); 

  if ($result->num_rows > 0)  
  { 
      // OUTPUT DATA OF EACH ROW 
      while($row = $result->fetch_assoc()) 
{ 
    echo "First Name: " . $row["firstName"] . " - Last Name: " . $row["lastName"] . " - Email: " . $row["email"] . " - Password: " . $row["password"] . " - Gender: " . $row["gender"] . "<br>";
} 
 
  }  
  else { 
      echo "0 results"; 
  } 


$conn->close();
?>