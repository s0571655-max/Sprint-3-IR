<?php

session_start();

if (!isset($_SESSION['pets'])) {
    $_SESSION['pets'] = [];
}

if (!isset($_SESSION['appointments'])) {
    $_SESSION['appointments'] = [];
}

require_once '../models/pet.php';

$action = $_GET['action'] ?? 'dashboard';

switch ($action) {

    case 'dashboard':
        
        $pets = array_map(function($petData) {
            return Pet::fromArray($petData);
        }, $_SESSION['pets']);

        include 'dashboard.php';
        break;

    case 'save_pet':

        $pet = new Pet(
            count($_SESSION['pets']) + 1,
            $_POST['name'],
            $_POST['species'],
            $_POST['breed'],
            (int) $_POST['age'],
            $_POST['weight'],
            $_POST['notes']
        );

        $_SESSION['pets'][] = $pet->toArray();

        header("Location: index.php?action=dashboard");
        exit;
        break;

    case 'delete_pet':

    $id = $_GET['id'];

    foreach ($_SESSION['pets'] as $key => $pet) {
        if ($pet['id'] == $id) {
            unset($_SESSION['pets'][$key]);
        }
    }

    $_SESSION['pets'] = array_values($_SESSION['pets']);

    header("Location: index.php?action=dashboard");
    exit;
    break;

    case 'add_appointment': 

    $pets = $_SESSION['pets'];
    $errors = [];
    $old = [];

    include 'appointments/add_appointment.php';
    break;

    case 'save_appointment':

    $errors = [];
    $old = $_POST;

    if (empty($_POST['pet_id'])) {
        $errors['pet_id'] = 'Please select a pet.';
    }

    if (empty($_POST['date'])) {
        $errors['date'] = 'Date is required.';
    }

    if (empty($_POST['time'])) {
        $errors['time'] = 'Time is required.';
    }

    if (empty($_POST['vet'])) {
        $errors['vet'] = 'Vet name is required.';
    }

    if (empty($_POST['reason'])) {
        $errors['reason'] = 'Reason is required.';
    }

    if (!empty($errors)) {
        $pets = $_SESSION['pets'];
        include 'appointments/add_appointment.php';
        break;
    }

    $petName = '';
    foreach ($_SESSION['pets'] as $pet) {
        if ($pet['id'] == $_POST['pet_id']) {
            $petName = $pet['name'];
        }
    }

    $_SESSION['appointments'][] = [
        'id' => count($_SESSION['appointments']) + 1,
        'pet_id' => $_POST['pet_id'],
        'pet_name' => $petName,
        'date' => $_POST['date'],
        'time' => $_POST['time'],
        'vet' => $_POST['vet'],
        'reason' => $_POST['reason'],
        'notes' => $_POST['notes']
    ];

    header("Location: index.php?action=dashboard");
    exit;
}