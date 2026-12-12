<?php 
    //start session to store data on server
    session_start();

    #require the database config since we need it to perform controller operations
    require_once __DIR__ . '/../config/database.php';

    $page = $_GET['page'] ?? 'auth';
    $action = $_GET['action'] ?? 'login';

    switch ($page) {
        case 'auth':
            require_once __DIR__ . '/../app/controllers/authController.php';

            switch ($action) {
                case 'register':
                    registerUser($connection);  //if the action is to register we call registerUser() function
                    break;
                case 'login':
                    loginUser($connection);  //if the action is to register we call loginUser() function
                    break;
                case 'logout':
                    logoutUser(); //if the action is to logout the lgoutUser() function is called
                    break;
                default:
                    loginUser($connection);
                    break;
                    # break is used to break out of the block
            }

            break;
        
        default:
            # if the page is different from auth, then the page is not found
            http_response_code(404);
            die("page not found");
    }

            