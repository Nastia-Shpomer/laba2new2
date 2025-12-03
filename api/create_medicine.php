<?php
error_reporting(E_ALL); 
ini_set('display_errors', 0);
ini_set('log_errors', 1);    

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../objects/medicine.php'; 

$database = new Database();
$db = $database->getConnection();
$medicine = new Medicine($db);

$data = json_decode(file_get_contents("php://input"), true);

if (
    !empty($data['код_лекарства']) &&
    !empty($data['название_лекарства']) &&
    !empty($data['дата_изготовления']) &&
    !empty($data['срок_годности']) &&
    !empty($data['количество_упаковок']) &&
    !empty($data['номер_аптеки'])
) {
    if ($medicine->create($data)) {
        http_response_code(201);
        echo json_encode(array("message" => "Запись о лекарстве была успешно добавлена."), JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(503); 
        echo json_encode(array("message" => "Невозможно добавить запись о лекарстве. Возможно, неверный код лекарства, которого нет в таблице Аптеки."), JSON_UNESCAPED_UNICODE);
    }
} else {
    http_response_code(400); 
    echo json_encode(array("message" => "Невозможно добавить запись о лекарстве. Данные неполные."), JSON_UNESCAPED_UNICODE);
}
?>
