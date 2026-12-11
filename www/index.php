<?php
$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: router.php' . ($query !== '' ? "?$query" : ''));

