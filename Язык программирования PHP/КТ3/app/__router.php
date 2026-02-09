<?php
$path = parse_url($_SERVER['REQUEST_URI'])['path'];
switch (rtrim($path, '/')):
    case '':
    case '/index.php':
        header('Location: /catalog');
        break;
    case '/catalog':
        require_once APP_DIR . 'catalog.php';
        break;
    case '/basket':
        require_once APP_DIR . 'basket.php';
        break;
    case '/admin':
        require_once ADMIN_DIR . 'admin.php';
        break;    
    case '/admin/add_item_to_catalog':
        require_once ADMIN_DIR . 'add_item_to_catalog.php';
        break;
    case '/admin/save_item_to_catalog':
        require_once ADMIN_DIR . 'save_item_to_catalog.php';
        break;    
    case '/add_item_to_basket':
        require_once APP_DIR . 'add_item_to_basket.php';
        break;
    case '/remove_item_from_basket':
        require_once APP_DIR . 'remove_item_from_basket.php';
        break;
    case '/create_order':
        require_once APP_DIR . 'create_order.php';
        break;
    case '/save_order':
        require_once APP_DIR . 'save_order.php';
        break;   
    case '/admin/orders':
        require_once ADMIN_DIR . 'orders.php';
        break;
    case '/admin/create_user':
        require_once ADMIN_DIR . 'create_user.php';
        break;
    case '/admin/save_user':
        require_once ADMIN_DIR . 'save_user.php';
        break;
    case '/enter':
        require_once APP_DIR . 'enter.php';
        break;
    case '/login':
        require_once APP_DIR . 'login.php';
        break;
    case '/admin/logout':
        require_once ADMIN_DIR . 'logout.php';
        break;
    default:
        require_once APP_DIR . '404.php';
endswitch;