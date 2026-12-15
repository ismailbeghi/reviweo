<?php
require_once __DIR__ . '/../src/bootstrap.php';
Auth::logout();
Auth::start();
flash('info', 'Tu es déconnecté.');
redirect('index.php');
