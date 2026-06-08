<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "perpustakaan"
);

if(!$conn){
    die("Connection failed." . mysqli_connect_error());
}

