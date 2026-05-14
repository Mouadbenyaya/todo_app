<?php
session_start();

if (!file_exists('data.php')) {
    die('Configuration file not found. Please copy data.example.php to data.php and configure your database settings.');
}

require_once 'database/Database.php';
require_once 'database/Query.php';
require_once 'controller/Todocontroller.php';
require_once 'controller/Logincontroller.php';
require_once 'controller/Registercontroller.php';
require_once 'middleware/Authmiddleware.php';

$config = require 'data.php';
$db = new Database($config['host'], $config['username'], $config['password'], $config['database'], $config['port']);
$query = new Query($db);

$auth = new Authmiddleware();
$todoController = new Todocontroller($query);
$loginController = new Logincontroller($query);
$registerController = new Registercontroller($query);

$page = $_GET['page'] ?? 'home';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = handlePost($page, $loginController, $registerController, $todoController);
}

if ($page === 'login' || $page === 'register') {
    include "views/{$page}.view.html";
} elseif ($page === 'home') {
    if (!$auth->handle()) {
        header('Location: ?page=login');
        exit;
    }
    $todos = $todoController->getTodos();
    include 'views/Acceuil.view.html';
} elseif ($page === 'logout') {
    $loginController->logout();
    header('Location: ?page=login');
    exit;
} else {
    echo 'Page not found';
}

function handlePost($page, $loginController, $registerController, $todoController) {
    if ($page === 'login') {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        try {
            $user = $loginController->login($email, $password);
            $_SESSION['user_id'] = $user['id'];
            header('Location: ?page=home');
            exit;
        } catch (Exception $e) {
            return $e->getMessage();
        }
    } elseif ($page === 'register') {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        try {
            if ($registerController->register($name, $email, $password)) {
                header('Location: ?page=login');
                exit;
            }
        } catch (Exception $e) {
            return $e->getMessage();
        }
    } elseif ($page === 'add_todo') {
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $priority = $_POST['priority'] ?? 'medium';
        $due_date = $_POST['due_date'] ?? null;
        $due_date = $due_date ? str_replace('T', ' ', $due_date) : null;
        $todoController->addTodo($title, $description, $priority, $due_date);
        header('Location: ?page=home');
        exit;
    } elseif ($page === 'update_todo') {
        $id = $_POST['id'] ?? 0;
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $priority = $_POST['priority'] ?? 'medium';
        $due_date = $_POST['due_date'] ?? null;
        $due_date = $due_date ? str_replace('T', ' ', $due_date) : null;
        $todoController->updateTodo($id, $title, $description, $priority, $due_date);
        header('Location: ?page=home');
        exit;
    } elseif ($page === 'complete_todo') {
        $id = $_POST['id'] ?? 0;
        $todoController->markTodoAsCompleted($id);
        header('Location: ?page=home');
        exit;
    } elseif ($page === 'delete_todo') {
        $id = $_POST['id'] ?? 0;
        $todoController->deleteTodo($id);
        header('Location: ?page=home');
        exit;
    }
    return '';
}
?> 
