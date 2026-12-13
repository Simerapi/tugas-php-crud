<?php
session_start();
session_destroy();          // hapus seluruh isi $_SESSION
header("location:login.php");
exit;
