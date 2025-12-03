<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';
include_once '../objects/medicine.php'; 

$database = new Database();
$db = $database->getConnection();
$medicine = new Medicine($db); 

$stmt = $medicine->readGroupedByMedicine(); 
$num = $stmt->rowCount();

if ($num > 0) {
    $response_arr = array();
    $response_arr["records"] = array();
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $item = array(
            "medicine_name" => $row['medicine_name'],
            "pharmacy_numbers" => $row['pharmacy_numbers'],
            "average_price" => $row['average_price']
        );
        array_push($response_arr["records"], $item);
    }
    
    http_response_code(200);
    echo json_encode($response_arr, JSON_UNESCAPED_UNICODE);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "Данные о лекарствах не найдены."), JSON_UNESCAPED_UNICODE);
}
?>
