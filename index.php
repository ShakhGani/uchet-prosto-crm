<?php
require_once 'config.php';
require_once 'classes/Database.php';
require_once 'classes/Contact.php';
require_once 'classes/Deal.php';

$db = new Database();

$menu = $_GET['menu'] ?? 'deals';
$id = $_GET['id'] ?? null;
$action = $_GET['action'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    if ($menu === 'deals') {
        $deal = new Deal($db);
        if ($id) {
            $deal->load($id);
        }
        $deal->name = $_POST['name'] ?? '';
        $deal->amount = $_POST['amount'] ?? null;
        $deal->contacts = $_POST['contacts'] ?? [];
        $deal->save();
        header("Location: index.php?menu=deals&id=" . $deal->id);
        exit;
    } elseif ($menu === 'contacts') {
        $contact = new Contact($db);
        if ($id) {
            $contact->load($id);
        }
        $contact->first_name = $_POST['first_name'] ?? '';
        $contact->last_name = $_POST['last_name'] ?? '';
        $contact->deals = $_POST['deals'] ?? [];
        $contact->save();
        header("Location: index.php?menu=contacts&id=" . $contact->id);
        exit;
    }
}

if ($action === 'delete') {
    if ($menu === 'deals' && $id) {
        $deal = new Deal($db);
        $deal->load($id);
        $deal->delete();
        header("Location: index.php?menu=deals");
        exit;
    } elseif ($menu === 'contacts' && $id) {
        $contact = new Contact($db);
        $contact->load($id);
        $contact->delete();
        header("Location: index.php?menu=contacts");
        exit;
    }
}

$selectedId = $id;
$activeMenu = $menu;

if ($menu === 'deals') {
    $deals = Deal::getAll($db);
    
    if ($action === 'create') {
        $currentDeal = new Deal($db);
        require 'templates/header.php';
        require 'templates/menu.php';
        require 'templates/deal_list.php';
        require 'templates/deal_form.php';
        require 'templates/footer.php';
    } elseif ($action === 'edit' && $id) {
        $currentDeal = new Deal($db);
        $currentDeal->load($id);
        require 'templates/header.php';
        require 'templates/menu.php';
        require 'templates/deal_list.php';
        require 'templates/deal_form.php';
        require 'templates/footer.php';
    } elseif ($id) {
        $currentDeal = new Deal($db);
        $currentDeal->load($id);
        require 'templates/header.php';
        require 'templates/menu.php';
        require 'templates/deal_list.php';
        require 'templates/deal_view.php';
        require 'templates/footer.php';
    } else {
        require 'templates/header.php';
        require 'templates/menu.php';
        require 'templates/deal_list.php';
        echo '<div class="content"><p>Выберите сделку из списка или создайте новую</p></div>';
        require 'templates/footer.php';
    }
} elseif ($menu === 'contacts') {
    $contacts = Contact::getAll($db);
    
    if ($action === 'create') {
        $currentContact = new Contact($db);
        require 'templates/header.php';
        require 'templates/menu.php';
        require 'templates/contact_list.php';
        require 'templates/contact_form.php';
        require 'templates/footer.php';
    } elseif ($action === 'edit' && $id) {
        $currentContact = new Contact($db);
        $currentContact->load($id);
        require 'templates/header.php';
        require 'templates/menu.php';
        require 'templates/contact_list.php';
        require 'templates/contact_form.php';
        require 'templates/footer.php';
    } elseif ($id) {
        $currentContact = new Contact($db);
        $currentContact->load($id);
        require 'templates/header.php';
        require 'templates/menu.php';
        require 'templates/contact_list.php';
        require 'templates/contact_view.php';
        require 'templates/footer.php';
    } else {
        require 'templates/header.php';
        require 'templates/menu.php';
        require 'templates/contact_list.php';
        echo '<div class="content"><p>Выберите контакт из списка или создайте новый</p></div>';
        require 'templates/footer.php';
    }
}