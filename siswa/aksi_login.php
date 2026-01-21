<?php
session_start();
include '../koneksi.php';

$nisn = $_POST['nisn'];
$kelas = $_POST['kelas'];

$data = mysqli_query($koneksi,"SELECT * FROM siswa WHERE nisn='$nisn' AND kelas='$kelas'");

$cek = mysqli_num_rows($data);

if($cek > 0){
     
		// buat session login dan nisn
		$_SESSION['nisn'] = $nisn;
		$_SESSION['kelas'] = $kelas;
		// alihkan ke halaman dashboard siswa
		header("location:dashboard.php");
 

 
}
    






