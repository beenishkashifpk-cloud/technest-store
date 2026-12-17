<?php
session_start();
$pdo = new PDO('mysql:host=127.0.0.1;port=3307;dbname=store_db;charset=utf8mb4', 'root', '',
  [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
