<?php 
   function getAllAirlines($connection) {
        $query = "SELECT * FROM airlines ORDER BY airline_name ASC ";
        $result = mysqli_query($connection, $query);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
   } 