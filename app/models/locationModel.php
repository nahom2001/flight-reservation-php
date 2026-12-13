<?php 
   function getAllLocations($connection) {
        $query = "SELECT * FROM locations ORDER BY country ASC ";
        $result = mysqli_query($connection, $query);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
   } 