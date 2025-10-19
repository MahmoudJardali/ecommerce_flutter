<?php

include "../connect.php";

$username = filterRequest("username");
$password = sha1("password");
$email = filterRequest("email");
$phone = filterRequest("phone");
$verifycode = rand(10000 , 99999);


$stmt = $con->prepare("SELECT * FROM users WHERE users_email = ? OR users_phone = ? ");
$stmt->execute(array($email, $phone));
$count = $stmt->rowCount();
if($count > 0){
    printFailure("Phone Or Email Exit");
} else{
    $data = array(
        "user_name" => $username,
        "user_password" => $password,
        "user_email" => $email,
        "user_phone" => $phone,
        "user_verifycode" => $verifycode,
    );
    sendEmail($email, "Verify Code", "Verification Code: $verifycode");
    insertData("users", $data);
}

?>