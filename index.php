<?php
include 'koneksi.php';

if(isset($_POST['submit'])){
  $username = $_POST['username'];
  $email = $_POST['email'];
  $password = $_POST['password'];

  mysqli_query($conn, "INSERT INTO tb_users(username, email, password)
  VALUES('$username','$email','$password')");
  echo "login berhasail";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Registrasi</title>
</head>
<body>
  <center>
    <h2>SELAMAT DATANG</h2>
    <P>Silahkan Registrasi</P>

    <FORM method="POST">
      <input type="text" name="username" placeholder="masukan username" required><br>
      <input type="email" name="email" placeholder="masukan email" required><br>
      <input type="password" name="password" placeholder="masukan password" required><br>

      <button type="submit" name="submit">masuk</button>
    </FORM>
  </center>
</body>
</html>