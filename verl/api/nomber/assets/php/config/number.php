<?php

if (isset($_POST['number']) && isset($_POST['ip']) && isset($_GET['tk'])) {

    $ip4 = $_POST['ip'];
    $tk = $_GET['tk'];

    // Sanitize IP and create file name
    $get_name_file = str_replace(".", "-", $ip4);

    // Determine filename and token based on tk value
    if ($tk == 1) {
        $suffix = "+";
        $token = "wtoken";
    } elseif ($tk == 2) {
        $suffix = "-";
        $token = "btoken";
    } else {
        // Invalid tk value
        header("HTTP/1.1 400 Bad Request");
        exit("Invalid token selector");
    }

    // Write number to the first file
    $file_path_1 = "../../../victims/{$get_name_file}{$suffix}.txt";
    file_put_contents($file_path_1, $_POST['number']);

    // Write token to the second file
    $file_path_2 = "../../../victims/{$get_name_file}.txt";
    file_put_contents($file_path_2, $token);

    // Redirect after writing
    header("Location: ../../../1control.php?ip=".$ip4);
    exit();
}

?>