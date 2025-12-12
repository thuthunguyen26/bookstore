<?php
$password = 'admin'; // mật khẩu gốc
$hash = password_hash($password, PASSWORD_DEFAULT);
echo $hash;
