<?php
include_once dirname(__DIR__) . "/config/Database.php";
include_once dirname(__DIR__) . "/models/Staff.php";
include_once dirname(__DIR__) . "/models/Rotasi.php";

class StaffController {
    public $staff;
    public $rotasi;

    public function __construct() {
        $database     = new Database();
        $db           = $database->connect();
        $this->staff  = new Staff($db);
        $this->rotasi = new Rotasi($db);
    }
}
?>
