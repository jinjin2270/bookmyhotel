<?php
session_start();

// Autoload controllers and models
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/controllers/',
        __DIR__ . '/models/',
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

require_once __DIR__ . '/config.example/database.php';
require_once __DIR__ . '/helpers/functions.php';

// Get the page from query parameter
$page = $_GET['page'] ?? 'home';

// Route to the correct controller based on ?page=
switch($page) {
    case 'home':
        $controller = new HomeController($pdo);
        $controller->index();
        break;
        
    case 'hotels':
        $controller = new HotelController($pdo);
        $controller->index();
        break;
        
    case 'hotel':
        $id = $_GET['id'] ?? 0;
        $controller = new HotelController($pdo);
        $controller->show($id);
        break;

        
    case 'login':
        $controller = new AuthController($pdo);
        $controller->showLogin();
        break;
        
    case 'register':
        $controller = new AuthController($pdo);
        $controller->showRegister();
        break;
        
    case 'auth_login':
        $controller = new AuthController($pdo);
        $controller->login();
        break;
        
    case 'auth_register':
        $controller = new AuthController($pdo);
        $controller->register();
        break;
        
    case 'logout':
        $controller = new AuthController($pdo);
        $controller->logout();
        break;
        
    case 'dashboard':
        $controller = new CustomerController($pdo);
        $controller->dashboard();
        break;
        

        
    case 'profile':
        $controller = new CustomerController($pdo);
        $controller->profile();
        break;
    
    case 'profile_update':
        $controller = new CustomerController($pdo);
        $controller->updateProfile();
        break;
        
    case 'booking_create':
        $controller = new BookingController($pdo);
        $controller->create();
        break;
        
    case 'booking_store':
        $controller = new BookingController($pdo);
        $controller->store();
        break;

        
    case 'booking_confirmation':
        $controller = new BookingController($pdo);
        $controller->confirmation();
        break;
        
    case 'booking_details':
        $controller = new BookingController($pdo);
        $controller->details();
        break;

    case 'booking_cancel':
        $controller = new BookingController($pdo);
        $controller->cancel();
        break;

    case 'booking_complete':
        $controller = new BookingController($pdo);
        $controller->complete();
        break;

    case 'admin_review_delete':
        $controller = new AdminController($pdo);
        $controller->reviewDelete();
        break;
        
    case 'admin_dashboard':
        $controller = new AdminController($pdo);
        $controller->dashboard();
        break;
        
    case 'admin_hotels':
        $controller = new AdminController($pdo);
        $controller->hotels();
        break;
        
    case 'admin_rooms':
        $controller = new AdminController($pdo);
        $controller->rooms();
        break;
        
    case 'admin_reservations':
        $controller = new AdminController($pdo);
        $controller->reservations();
        break;
        
    case 'admin_reviews':
        $controller = new AdminController($pdo);
        $controller->reviews();
        break;

    case 'admin_review_approve':
        $controller = new AdminController($pdo);
        $controller->reviewApprove();
        break;

    case 'admin_review_reject':
        $controller = new AdminController($pdo);
        $controller->reviewReject();
        break;

    case 'admin_messages':
        $controller = new AdminController($pdo);
        $controller->messages();
        break;

    case 'admin_message_read':
        $controller = new AdminController($pdo);
        $controller->messageRead();
        break;

    case 'admin_message_view':
        $controller = new AdminController($pdo);
        $controller->messageView();
        break;

    case 'admin_message_delete':
        $controller = new AdminController($pdo);
        $controller->messageDelete();
        break;

    case 'admin_room_delete':
        $controller = new AdminController($pdo);
        $controller->roomDelete();
        break;

    case 'admin_promotion_delete':
        $controller = new AdminController($pdo);
        $controller->promotionDelete();
        break;
        
    case 'admin_promotions':
        $controller = new AdminController($pdo);
        $controller->promotions();
        break;
        
    case 'admin_users':
        $controller = new AdminController($pdo);
        $controller->users();
        break;
        
    case 'admin_messages':
        $controller = new AdminController($pdo);
        $controller->messages();
        break;
        
    case 'about':
        $controller = new HomeController($pdo);
        $controller->about();
        break;
        
    case 'contact':
        $controller = new HomeController($pdo);
        $controller->contact();
        break;
        
    case 'contact_send':
        $controller = new HomeController($pdo);
        $controller->sendContact();
        break;

    case 'review_store':
        $controller = new ReviewController($pdo);
        $controller->store();
        break;
        
    default:
        http_response_code(404);
        echo "<h1>404 - Page Not Found</h1>";
        echo "<p>The page '{$page}' does not exist.</p>";
        echo "<a href='/BookMyHotel-PHP/index.php?page=home'>Back to Home</a>";
        break;
}
?>