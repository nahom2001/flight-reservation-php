<?php 
   function getAllFares($connection) {
        $query = "SELECT * FROM fare_classes ORDER BY fare_id ASC ";
        $result = mysqli_query($connection, $query);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
   } 