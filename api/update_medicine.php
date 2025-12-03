<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../objects/medicine.php'; 

$database = new Database();
$db = $database->getConnection();
$medicine = new Medicine($db);

$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['код_лекарства']) && !empty($data['номер_аптеки'])) {
    if ($medicine->update($data)) {
        http_response_code(200);
        echo json_encode(array("message" => "Данные о лекарстве были успешно обновлены."), JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(503); 
        echo json_encode(array("message" => "Невозможно обновить данные лекарства. Ошибка сервера БД."), JSON_UNESCAPED_UNICODE);
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Невозможно обновить данные лекарства. Не хватает ключевых полей (код лекарства или номер аптеки)."), JSON_UNESCAPED_UNICODE);
}
?>
