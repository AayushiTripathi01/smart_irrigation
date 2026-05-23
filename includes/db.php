<?php
$conn = new mysqli("localhost", "root", "", "");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create DB
$conn->query("CREATE DATABASE IF NOT EXISTS aquaglow");
$conn->select_db("aquaglow");

// Users table
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(100)
)");

// Sensors table
$conn->query("CREATE TABLE IF NOT EXISTS sensors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moisture FLOAT,
    temperature FLOAT,
    pump_status VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS settings (
    id INT PRIMARY KEY,
    threshold FLOAT DEFAULT 50,
    mode VARCHAR(10) DEFAULT 'AUTO'
)");
$conn->query("INSERT IGNORE INTO settings (id, threshold, mode) VALUES (1,50,'AUTO')");
?>