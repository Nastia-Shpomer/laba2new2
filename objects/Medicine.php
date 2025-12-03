<?php

class Medicine
{
    private $conn;
    private $table_medicines = "Лекарства"; 
    private $table_pharmacies = "Аптеки";    
    public $kod_lekarstva;
    public $nazvanie_lekarstva;
    public $data_izgotovleniya;
    public $srok_godnosti;
    public $kolichestvo_upakovok;
    public $nomer_apteki;
    public $stoimost_lekarstv;

    public function __construct($db)
    {
        $this->conn = $db;
    }
     public function readGroupedByMedicine()
    {

        $query = "
            SELECT 
                L.`название лекарства` AS medicine_name,
                -- GROUP_CONCAT объединяет все номера аптек в одну строку через запятую
                GROUP_CONCAT(DISTINCT L.`номер аптеки` ORDER BY L.`номер аптеки`) AS pharmacy_numbers,
                -- Получаем среднюю цену из таблицы Аптеки для отображения
                AVG(A.`цена за единицу`) AS average_price
            FROM 
                " . $this->table_medicines . " L
            JOIN
                " . $this->table_pharmacies . " A ON L.`код лекарства` = A.`код лекарства`
            GROUP BY 
                L.`название лекарства`
            ORDER BY 
                L.`название лекарства` ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function read()
    {
        $query = "SELECT
                    `код лекарства`,
                    `название лекарства`,
                    `дата изготовления`,
                    `срок годности`,
                    `количество упаковок`,
                    `номер аптеки`,
                    `стоимость лекарств`
                FROM
                    " . $this->table_medicines . "
                ORDER BY
                    `название лекарства` ASC, `номер аптеки` ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }


    public function create($data)
    {

        

        $price_query = "SELECT `цена за единицу` FROM " . $this->table_pharmacies . " WHERE `код лекарства` = :kod_lekarstva LIMIT 0,1";
        $price_stmt = $this->conn->prepare($price_query);
        $price_stmt->bindParam(":kod_lekarstva", $data['код_лекарства']);
        $price_stmt->execute();
        $price_row = $price_stmt->fetch(PDO::FETCH_ASSOC);

        if (!$price_row) {

            return false; 
        }

        $cena_za_edinitsu = $price_row['цена за единицу'];
        $kolichestvo = $data['количество_упаковок'];
        $stoimost_lekarstv = $cena_za_edinitsu * $kolichestvo;


        $query = "INSERT INTO " . $this->table_medicines . "
                SET
                    `код лекарства`=:kod_lekarstva,
                    `название лекарства`=:nazv_lekarstva,
                    `дата изготовления`=:data_izg,
                    `срок годности`=:srok_godn,
                    `количество упаковок`=:kol_upak,
                    `номер аптеки`=:nomer_apteki,
                    `стоимость лекарств`=:stoimost";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":kod_lekarstva", htmlspecialchars(strip_tags($data['код_лекарства'])));
        $stmt->bindParam(":nazv_lekarstva", htmlspecialchars(strip_tags($data['название_лекарства'])));
        $stmt->bindParam(":data_izg", $data['дата_изготовления']);
        $stmt->bindParam(":srok_godn", $data['срок_годности']);
        $stmt->bindParam(":kol_upak", $kolichestvo);
        $stmt->bindParam(":nomer_apteki", htmlspecialchars(strip_tags($data['номер_аптеки'])));
        $stmt->bindParam(":stoimost", $stoimost_lekarstv);
    
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }


    public function update($data)
    {

        $price_query = "SELECT `цена за единицу` FROM " . $this->table_pharmacies . " WHERE `код лекарства` = :kod_lekarstva LIMIT 0,1";
        $price_stmt = $this->conn->prepare($price_query);
        $price_stmt->bindParam(":kod_lekarstva", $data['код_лекарства']);
        $price_stmt->execute();
        $price_row = $price_stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$price_row) return false;

        $cena_za_edinitsu = $price_row['цена за единицу'];
        $kolichestvo = $data['количество_упаковок'];
        $stoimost_lekarstv = $cena_za_edinitsu * $kolichestvo;


        $query = "UPDATE " . $this->table_medicines . "
                SET
                    `название лекарства`=:nazv_lekarstva,
                    `дата изготовления`=:data_izg,
                    `срок годности`=:srok_godn,
                    `количество упаковок`=:kol_upak,
                    `стоимость лекарств`=:stoimost
                WHERE
                    `код лекарства`=:kod_lekarstva AND `номер аптеки`=:nomer_apteki";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nazv_lekarstva", htmlspecialchars(strip_tags($data['название_лекарства'])));
        $stmt->bindParam(":data_izg", $data['дата_изготовления']);
        $stmt->bindParam(":srok_godn", $data['срок_годности']);
        $stmt->bindParam(":kol_upak", $kolichestvo);
        $stmt->bindParam(":stoimost", $stoimost_lekarstv); 
        $stmt->bindParam(":kod_lekarstva", htmlspecialchars(strip_tags($data['код_лекарства'])));
        $stmt->bindParam(":nomer_apteki", htmlspecialchars(strip_tags($data['номер_apteki'])));

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete($kod_lekarstva, $nomer_apteki)
    {
        $query = "DELETE FROM " . $this->table_medicines . " WHERE `код лекарства` = :kod AND `номер аптеки` = :nomer";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":kod", htmlspecialchars(strip_tags($kod_lekarstva)));
        $stmt->bindParam(":nomer", htmlspecialchars(strip_tags($nomer_apteki)));
        if ($stmt->execute()) { return true; }
        return false;
    }
    

    public function getPharmaciesWithMedicine($medicineName) {
        $query = "
            SELECT 
                A.`название лекарства` AS full_name, 
                A.`цена за единицу`,
                L.`номер аптеки`,
                L.`количество упаковок`
            FROM 
                " . $this->table_medicines . " L
            JOIN 
                " . $this->table_pharmacies . " A ON L.`код лекарства` = A.`код лекарства`
            WHERE 
                L.`название лекарства` = :medicine_name
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":medicine_name", htmlspecialchars(strip_tags($medicineName)));
        $stmt->execute();
        return $stmt;
    }

    public function deleteExpiredMedicines()
    {

        $query = "DELETE FROM " . $this->table_medicines . " WHERE `срок годности` < NOW()";
        
        $stmt = $this->conn->prepare($query);
        
        if ($stmt->execute()) { 
            return $stmt->rowCount(); 
        }
        return false;
    }
}
?>
