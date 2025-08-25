<?php
// Mme Daoued Patisserie - Database Connection
// Created: 2025-08-24

require_once 'config.php';

// Create database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

// Function to execute prepared statement safely
function executeQuery($conn, $sql, $params = [], $types = '') {
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        return false;
    }
    
    if (!empty($params) && !empty($types)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $result = $stmt->execute();
    
    if (!$result) {
        $stmt->close();
        return false;
    }
    
    $data = $stmt->get_result();
    $stmt->close();
    
    return $data;
}

// Function to get single row
function getRow($conn, $sql, $params = [], $types = '') {
    $result = executeQuery($conn, $sql, $params, $types);
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

// Function to get all rows
function getRows($conn, $sql, $params = [], $types = '') {
    $result = executeQuery($conn, $sql, $params, $types);
    if ($result) {
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    return [];
}

// Function to insert data and return last insert ID
function insertData($conn, $sql, $params = [], $types = '') {
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        return false;
    }
    
    if (!empty($params) && !empty($types)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $result = $stmt->execute();
    
    if ($result) {
        $insertId = $conn->insert_id;
        $stmt->close();
        return $insertId;
    }
    
    $stmt->close();
    return false;
}

// Function to update/delete data
function updateData($conn, $sql, $params = [], $types = '') {
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        return false;
    }
    
    if (!empty($params) && !empty($types)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $result = $stmt->execute();
    $affectedRows = $stmt->affected_rows;
    $stmt->close();
    
    return $result ? $affectedRows : false;
}

// Function to escape string for safe SQL queries
function escapeString($conn, $string) {
    return $conn->real_escape_string($string);
}

// Function to close database connection
function closeConnection($conn) {
    if ($conn) {
        $conn->close();
    }
}
?>