<?php
require_once __DIR__ . '/includes/functions.php';
logout();
session_start();
flash('success', 'Çıkış yapıldı.');
redirect('index.php');
