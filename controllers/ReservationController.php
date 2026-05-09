<?php

require_once __DIR__ . '/../models/ReservationModel.php';

class ReservationController {
    private $model;

    public function __construct($pdo) {
        $this->model = new ReservationModel($pdo);
    }

    public function showForm() {
        $errors = '';
        require __DIR__ . '/../views/user/reservation_form.php';
    }

    public function submitForm() {
        $errors = '';

        $required = ['name', 'contact', 'room_capacity', 'room_type', 'payment', 'from', 'to'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                $errors = "Please complete all required fields.";
                break;
            }
        }

        if ($errors) {

            require __DIR__ . '/../views/user/reservation_form.php';
            return;
        }

        $data = [
            'name'          => $_POST['name'],
            'contact'       => $_POST['contact'],
            'room_capacity' => $_POST['room_capacity'],
            'room_type'     => $_POST['room_type'],
            'payment'       => $_POST['payment'],
            'date_from'     => $_POST['from'],
            'date_to'       => $_POST['to'],
            'status'        => 'Pending',
        ];

        $newId = $this->model->create($data);
        header("Location: /HotelReservationSystemMidorikawaTucker/index.php?page=billing&id=" . $newId);
        exit();
    }
}
