<?php
require 'koneksi.php';
session_unset();
session_destroy();
redirect('login.php');
?>