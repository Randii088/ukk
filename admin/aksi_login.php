<?php
session_start();
include '../koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$data = mysqli_query($koneksi,"SELECT * FROM admin WHERE username='$username' AND password='$password'");

$cek = mysqli_num_rows($data);

if($cek > 0){
     
		// buat session login dan username
		$_SESSION['username'] = $username;
		$_SESSION['password'] = $password;
		// alihkan ke halaman dashboard admin
		header("location:dashboard.php");
 

 
}
    






