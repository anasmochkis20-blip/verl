<?php
	
	if ($_POST['step'] == "control") {
		$ip4 = $_POST['ip'];
		$get_name_file = str_replace(".", "-", $ip4);
        $fp = fopen('../../../victims/'. $get_name_file .'.txt', 'wb');
        fwrite($fp, $_POST['to']);
        fclose($fp);
        header("location: ../../../1control.php?ip=" . $_POST['ip']);
        exit(); 
    }

?>