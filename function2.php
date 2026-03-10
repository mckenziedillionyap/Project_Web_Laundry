<?php

function db(){

$conn = mysqli_connect(
"localhost",
"root",
"",
"laundry"
);

return $conn;

}

function tampil(){

$data = mysqli_query(db(),"SELECT * FROM pesanan");

$rows = [];

while($row = mysqli_fetch_assoc($data)){
$rows[] = $row;
}

return $rows;

}

function tambah($nama,$berat,$layanan,$status){

$query = "INSERT INTO pesanan VALUES(
NULL,
'$nama',
'$berat',
'$layanan',
'$status'
)";

mysqli_query(db(),$query);

}

?>