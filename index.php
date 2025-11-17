<?php
include_once 'Controllers/MahasiswaController.php';

$controller = new MahasiswaController();

// Routing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle form submission
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'save':
                $success = $controller->add(
                    $_POST['nim'] ?? '', 
                    $_POST['nama'] ?? '', 
                    $_POST['email'] ?? '', 
                    $_POST['jurusan'] ?? '', 
                    $_POST['password'] ?? '', 
                    $_POST['angkatan'] ?? '',
                    $_POST['nohp'] ?? ''
                );
                if ($success) {
                    header('Location: index.php');
                    exit;
                } else {
                    // Tampilkan form lagi dengan error
                    $errors = $controller->getErrors();
                    $controller->showAddForm($errors);
                }
                break;
            case 'update':
                $nim_old = $_POST['nim_old'] ?? '';
                $success = $controller->update(
                    $nim_old, 
                    $_POST['nama'] ?? '', 
                    $_POST['email'] ?? '', 
                    $_POST['jurusan'] ?? '', 
                    $nim_old, 
                    $_POST['password'] ?? '', 
                    $_POST['angkatan'] ?? '',
                    $_POST['nohp'] ?? ''
                );
                if ($success) {
                    header('Location: index.php');
                    exit;
                } else {
                    // Tampilkan form lagi dengan error dan data POST
                    $errors = $controller->getErrors();
                    // Simpan data POST ke variabel untuk digunakan di form
                    $_POST['nim'] = $nim_old; // Untuk form edit, NIM tidak bisa diubah
                    $controller->showEditForm($nim_old, $errors);
                }
                break;
        }
    }
} else {
    // Handle GET requests
    if (isset($_GET['action'])) {
        switch ($_GET['action']) {
            case 'add':
                $controller->showAddForm();
                break;
            case 'edit':
                if (isset($_GET['nim'])) {
                    $controller->showEditForm($_GET['nim']);
                } else {
                    $controller->viewAll();
                }
                break;
            case 'delete':
                if (isset($_GET['nim'])) {
                    $controller->delete($_GET['nim']);
                    header('Location: index.php');
                    exit;
                }
                break;
            default:
                $controller->viewAll();
        }
    } else {
        $controller->viewAll();
    }
}
?>
