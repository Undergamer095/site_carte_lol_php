<?php
session_start();
header('Content-Type: application/json');

if(isset($_SESSION['pseudo'])){
    echo json_encode(['pseudo' => $_SESSION['pseudo']]);
} else {
    echo json_encode(['pseudo' => null]);
}
?>