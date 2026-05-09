<?php

class ReservationModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll($search = '') {
        if ($search) {
            $stmt = $this->pdo->prepare(
                "SELECT * FROM reservations WHERE name LIKE ? OR room_type LIKE ? ORDER BY id DESC"
            );
            $stmt->execute(["%$search%", "%$search%"]);
        } else {
            $stmt = $this->pdo->query("SELECT * FROM reservations ORDER BY id DESC");
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM reservations WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO reservations (name, contact, room_capacity, room_type, payment, date_from, date_to, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['name'],
            $data['contact'],
            $data['room_capacity'],
            $data['room_type'],
            $data['payment'],
            $data['date_from'],
            $data['date_to'],
            $data['status'] ?? 'Pending',
        ]);
        return $this->pdo->lastInsertId();
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare(
            "UPDATE reservations
             SET name=?, contact=?, room_capacity=?, room_type=?, payment=?, date_from=?, date_to=?, status=?
             WHERE id=?"
        );
        $stmt->execute([
            $data['name'],
            $data['contact'],
            $data['room_capacity'],
            $data['room_type'],
            $data['payment'],
            $data['date_from'],
            $data['date_to'],
            $data['status'],
            $id,
        ]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM reservations WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function countAll() {
        return $this->pdo->query("SELECT COUNT(*) FROM reservations")->fetchColumn();
    }

    public function countByStatus($status) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM reservations WHERE status = ?");
        $stmt->execute([$status]);
        return $stmt->fetchColumn();
    }
}
