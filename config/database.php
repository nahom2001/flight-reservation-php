<?php 
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $server = "localhost";
    $username = "root";
    $password = "";
    $dbName = "flight_reservation_db";

    # defensive programming
    try {
    // testing connection in a try block
    $connection = mysqli_connect($server, $username, $password, $dbName);
    }
    # catching exceptions for failure
    catch(mysqli_sql_exception){ 
        http_response_code(500);  // http-response-code prevents wrong redirects
        die("Database connection failed");
    }


