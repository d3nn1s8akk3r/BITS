<?php
// index.php main entry point 

require_once 'config.php';
require_once 'data.php';
require_once 'functions.php';

$offerte_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'form-handler.php';
}

include 'header.php';
include 'sections.php';
include 'footer.php';
