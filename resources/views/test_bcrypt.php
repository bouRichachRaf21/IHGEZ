<?php
$password = 'your_password_here';
$hashedPassword = bcrypt($password);
echo $hashedPassword;