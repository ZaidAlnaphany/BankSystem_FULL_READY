<?php
$conn = new mysqli("localhost","root","","bank");
if($conn->connect_error){ die("DB Error"); }
