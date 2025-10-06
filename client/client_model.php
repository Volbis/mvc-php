<?php
    class Client {
        private $db;
        public function __construct($connect) { $this->db = $connect; }
        
        public function getAll() {
            return $this->db->query("SELECT * FROM client")->fetchAll(PDO::FETCH_ASSOC);
        }

        public function insert($nom, $adresse, $numero_telephone) {
            $sql = "INSERT INTO client (nom, adresse, numero_telephone) VALUES (:nom, :adresse, :numero_telephone)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':adresse', $adresse);
            $stmt->bindParam(':numero_telephone', $numero_telephone);
            return $stmt->execute();
        }
    }
?> 