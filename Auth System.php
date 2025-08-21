<?php 
const userName = "admin";
const password = "1234";

// echo "Enter username";
// $Username = readline();

// echo "Enter Password";
// $Password = readline();

if(empty($Username) || empty($Password)){
    echo "Username or Password Is blank !";

}else{
    if($Username === $userName && $Password === $password){
        echo "Login Succesful ! Login Dashbord";
    }else{
        echo "Invalid Username or Password";
    }
}

// Output: Username or Password Is blank !

echo "<br>";

$inputUsername = "admin";
$inputPassword = "1234";


if ($inputUsername === $inputUsername && $inputPassword === $inputPassword) {
    echo "Login Successful";
} else {
    echo "Invalid username or password";
}

?>
