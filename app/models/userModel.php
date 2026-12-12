<?php  
    function findUserByEmail($connection, $email) {
        //standard sql query
        $query = "SELECT * FROM users WHERE email = ? LIMIT 1";

        //prepared statement -> prevent sql injection
        $statement = mysqli_prepare($connection, $query);
        
        //bind parameter to ensure data consistency
        mysqli_stmt_bind_param($statement, "s", $email);  
        mysqli_stmt_execute($statement); //execute the query

        $result = mysqli_stmt_get_result($statement);
        return mysqli_fetch_assoc($result); // returns an associative array (keyy-value pairs)


    }

    function createUser($connection, $fullName, $email, $hashedPassword) {
        $query = "INSERT INTO users (full_name, email, password_hash)
                    VALUES(?, ?, ?)";
        $statement = mysqli_prepare($connection, $query);

        mysqli_stmt_bind_param($statement, "sss", $fullname, $email, $hashedPassword);
        return mysqli_stmt_execute($statement);
    }