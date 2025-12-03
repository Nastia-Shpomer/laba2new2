<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';
include_once '../objects/medicine.php';


$database = new Database();
$db = $database->getConnection();
$medicine = new Medicine($db); 

$stmt = $medicine->read(); 
$num = $stmt->rowCount();

if ($num > 0) {
    $response_arr = array();
    $response_arr["records"] = array();
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        
        $medicine_item = array(
            "код_лекарства" => $row['код лекарства'],
            "название_лекарства" => $row['название лекарства'],
            "дата_изготовления" => $row['дата изготовления'],
            "срок_годности" => $row['срок годности'],
            "количество_упаковок" => $row['количество упаковок'],
            "номер_аптеки" => $row['номер аптеки'],
            "стоимость_лекарств" => $row['стоимость лекарств']
        );

        array_push($response_arr["records"], $medicine_item);
    }

    
    http_response_code(200);
    echo json_encode($response_arr, JSON_UNESCAPED_UNICODE);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "Данные о лекарствах не найдены."), JSON_UNESCAPED_UNICODE);
}
?>