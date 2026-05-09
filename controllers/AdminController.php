<?php

require_once __DIR__ . '/../models/ReservationModel.php';

class AdminController {
    private $model;

    public function __construct($pdo) {
        $this->model = new ReservationModel($pdo);
    }

    public function dashboard() {
        $this->requireAdminSession();

        $search       = $_GET['search'] ?? '';
        $reservations = $this->model->getAll($search);
        $total        = $this->model->countAll();
        $pending      = $this->model->countByStatus('Pending');
        $confirmed    = $this->model->countByStatus('Confirmed');
        $edit         = null;

        if (isset($_GET['edit'])) {
            $edit = $this->model->getById($_GET['edit']);
        }

        require __DIR__ . '/../views/admin/dashboard.php';
    }

    public function save() {
        $this->requireAdminSession();

        $data = [
            'name'          => $_POST['name']          ?? '',
            'contact'       => $_POST['contact']       ?? '',
            'room_capacity' => $_POST['room_capacity']  ?? '',
            'room_type'     => $_POST['room_type']      ?? '',
            'payment'       => $_POST['payment']        ?? '',
            'date_from'     => $_POST['date_from']      ?? '',
            'date_to'       => $_POST['date_to']        ?? '',
            'status'        => $_POST['status']         ?? 'Pending',
        ];

        $id = $_POST['id'] ?? '';

        if ($id) {
            $this->model->update($id, $data);
        } else {
            $this->model->create($data);
        }

        header("Location: /HotelReservationSystemMidorikawaTucker/index.php?page=admin");
        exit();
    }

    public function delete($id) {
        $this->requireAdminSession();
        $this->model->delete($id);
        header("Location: /HotelReservationSystemMidorikawaTucker/index.php?page=admin");
        exit();
    }

    private function requireAdminSession() {
        if (!isset($_SESSION['admin'])) {
            header("Location: /HotelReservationSystemMidorikawaTucker/index.php?page=admin_login");
            exit();
        }
    }
}
