<?php 
    require __DIR__ . '/../models/reservationModel.php';
    require __DIR__ . '/../models/locationModel.php';
    require __DIR__ . '/../models/airlineModel.php';
    require __DIR__ . '/../models/fareModel.php';

    if(empty($_SESSION['user_id'])) {
        header("location: index.php?page=auth&action=login");
        exit;
    }

    function listReservation($connection) {
        $reservations  = [];

        if($_SESSION['role'] === 'passenger') {
            $reservations = getReservationsByUser($connection, $_SESSION['user_id']);
        }
        elseif ($_SESSION['role'] === 'agent' || $_SESSION['role'] === 'admin') {
            $reservations = getAllReservations($connection);
        }

        require __DIR__ . '/../views/reservations/index.php';
    }
