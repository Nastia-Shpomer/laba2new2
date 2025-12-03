<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../objects/medicine.php'; 

$database = new Database();
$db = $database->getConnection();
$medicine = new Medicine($db);

$data = json_decode(file_get_contents("php://input"), true);
if (!empty($data['код_лекарства']) && !empty($data['номер_аптеки'])) {
    if ($medicine->delete($data['код_лекарства'], $data['номер_аптеки'])) {
        http_response_code(200); 
        echo json_encode(array("message" => "Запись о лекарстве была успешно удалена."), JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Невозможно удалить запись о лекарстве."), JSON_UNESCAPED_UNICODE);
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Невозможно удалить запись о лекарстве. Не хватает ключевых полей."), JSON_UNESCAPED_UNICODE);
}

?>
