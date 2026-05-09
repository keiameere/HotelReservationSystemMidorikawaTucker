<?php

require_once __DIR__ . '/../models/ReservationModel.php';
require_once __DIR__ . '/../models/BillingModel.php';

class BillingController {
    private $reservationModel;
    private $billingModel;

    public function __construct($pdo) {
        $this->reservationModel = new ReservationModel($pdo);
        $this->billingModel     = new BillingModel();
    }

    public function show($id) {
        if (empty($id)) {
            header("Location: /HotelReservationSystemMidorikawaTucker/index.php?page=reservation");
            exit();
        }

        $reservation = $this->reservationModel->getById($id);

        if (!$reservation) {
            header("Location: /HotelReservationSystemMidorikawaTucker/index.php?page=reservation");
            exit();
        }

        $billing = $this->billingModel->calculate($reservation);

        require __DIR__ . '/../views/user/billing.php';
    }
}
