<?php

namespace App;

use PDO;
use PDOException;

require_once __DIR__ . '/Database.php';

class QnA extends Database {

    public function getAllQuestions() {
        try {
            $stmt = $this->connection->query("SELECT * FROM qna");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo $e->getMessage();
            return [];
        }
    }
}