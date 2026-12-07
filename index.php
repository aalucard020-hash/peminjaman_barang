<?php
require_once __DIR__ . '/config/app.php';
if (!empty($_SESSION['user'])) go(role_home($_SESSION['user']['role']));
go('login.php');
