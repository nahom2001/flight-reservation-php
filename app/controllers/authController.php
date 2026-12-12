<?php 
    require_once __DIR__ . "/../models/userModel.php";


        #function to show register view
    function showRegister($error = '') {
        require __DIR__ . "/../views/auth/register.php";
    }

    function registerUser ($connection) {
        //check if the request method is post
        if($_SERVER['REQUEST_METHOD'] !== "POST") {
            showRegister();
            return;
        }
        $fullname = trim($_POST['fullname'] ?? ''); //sanitizing input
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if($fullname === '' || $email === '' || $password === '') {
            #validation: if no input redirect to the registration page
            showRegister("please enter all feilds");
            return;
            
        }

        $existingUser = findUserByEmail($connection, $email);
            #validation: if the user is existing, redirect to registration wtih already existing message
        if($existingUser) {
            showRegister("Email i s already registered");
            return;
        }

            #security: hash password -> compromised does not equal exposed
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        createUser($connection, $fullname, $email, $hashedPassword);

            #use header function to redirect user to login after registration
        header("location: index.php?page=auth&action=login");
        exit;
    }

    function showLogin ($error = '') {
        require __DIR__ . "/../views/auth/login.php";
    }

    function loginUser ($connection) {
        if ($_SERVER['REQUEST_METHOD'] !== "POST") {
            showLogin();
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = findUserByEmail($connection, $email);
            #if either the user doesn't exist or the password doesn't verify -> showLogin()
        if (!$user || !password_verify($password, $user['password_hash'])) {
            showLogin("Invalid username or password");
            return;
        }

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role'] = $user['role'];

        header("location: index.php?page=reservation&action=index");
        exit;
    }

    function logoutUser() {
        session_unset();
        session_destroy();
        header("location: index.php?page=auth&action=login");
        exit;
    }
