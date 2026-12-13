<?php
    function createReservation($connection, $data) {
        $query = "INSERT INTO reservations ( booking_reference, 
                                                user_id,
                                                passenger_title,
                                                passenger_first_name,
                                                passenger_last_name,
                                                contact_title,
                                                contact_first_name,
                                                contact_last_name,
                                                contact_email,
                                                contact_area_code,
                                                contact_phone,
                                                street_address,
                                                street_address_line2,
                                                flight_type,
                                                departure_datetime,
                                                return_datetime,
                                                departing_from_id,
                                                destination_id,
                                                airline_id,
                                                fare_id
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $statement = mysqli_prepare($connection, $query);

        mysqli_stmt_bind_param(
            $statement,
            "sissssssssssssssiiii",
            $data['booking_reference'],
            $data['user_id'],
            $data['passenger_title'],
            $data['passenger_first_name'],
            $data['passenger_last_name'],
            $data['contact_title'],
            $data['contact_first_name'],
            $data['contact_last_name'],
            $data['contact_email'],
            $data['contact_area_code'],
            $data['contact_phone'],
            $data['street_address'],
            $data['street_address_line2'],
            $data['flight_type'],
            $data['departure_datetime'],
            $data['return_datetime'],
            $data['departing_from_id'],
            $data['destination_id'],
            $data['airline_id'],
            $data['fare_id']
        );

        return mysqli_stmt_execute($statement);
    }

    function getReservationsByUser($connection, $userId) {
        $query = "SELECT
            r.*,
            dep.city AS departing_city,
            dep.airport_code AS departing_code,
            dest.city AS destination_city,
            dest.airport_code AS destination_code,
            a.airline_name,
            a.iata_code,
            f.fare_name
        FROM reservations r
        JOIN locations dep ON r.departing_from_id = dep.location_id
        JOIN locations dest ON r.destination_id = dest.location_id
        JOIN airlines a ON r.airline_id = a.airline_id
        JOIN fare_classes f ON r.fare_id = f.fare_id
        WHERE r.user_id = ?
        ORDER BY r.created_at DESC";

        $statement = mysqli_prepare($connection, $query);
        mysqli_stmt_bind_param($statement, "i", $userId);
        mysqli_stmt_execute($statement);

        $result = mysqli_stmt_get_result($statement);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    function getAllReservations($connection) {
        $query = "SELECT
            r.*,
            dep.city AS departing_city,
            dep.airport_code AS departing_code,
            dest.city AS destination_city,
            dest.airport_code AS destination_code,
            a.airline_name,
            a.iata_code,
            f.fare_name
        FROM reservations r
        JOIN locations dep ON r.departing_from_id = dep.location_id
        JOIN locations dest ON r.destination_id = dest.location_id
        JOIN airlines a ON r.airline_id = a.airline_id
        JOIN fare_classes f ON r.fare_id = f.fare_id
        ORDER BY r.created_at DESC";

        $result = mysqli_query($connection, $query);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    function updateReservationStatus($connection, $reservationId, $status, $handledBy) {
        $query = "UPDATE reservations
                SET status = ?, handled_by = ?
                WHERE reservation_id = ?";

        $statement = mysqli_prepare($connection, $query);
        mysqli_stmt_bind_param($statement, "sii", $status, $handledBy, $reservationId);

        return mysqli_stmt_execute($statement);
    }

    function deleteReservation($connection, $reservationId) {
        $query = "DELETE FROM reservations WHERE reservation_id = ?";

        $statement = mysqli_prepare($connection, $query);
        mysqli_stmt_bind_param($statement, "i", $reservationId);

        return mysqli_stmt_execute($statement);
    }