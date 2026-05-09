<?php

class AuthController {

    public function showLogin() {
        if (isset($_SESSION['admin'])) {
            header("Location: /HotelReservationSystemMidorikawaTucker/index.php?page=admin");
            exit();
        }
        $error = '';
        require __DIR__ . '/../views/admin/login.php';
    }

    public function processLogin() {
        $user  = $_POST['username'] ?? '';
        $pass  = $_POST['password'] ?? '';
        $error = '';

        if ($user === 'admin' && $pass === 'admin123') {
            $_SESSION['admin'] = true;
            header("Location: /HotelReservationSystemMidorikawaTucker/index.php?page=admin");
            exit();
        } else {
            $error = "Invalid username or password.";
            require __DIR__ . '/../views/admin/login.php';
        }
    }

    public function logout() {
        session_destroy();
        header("Location: /HotelReservationSystemMidorikawaTucker/index.php?page=admin_login");
        exit();
    }
}
