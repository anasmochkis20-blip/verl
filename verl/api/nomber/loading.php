<?php 
	error_reporting(0);
    session_start();
	
	include "./assets/php/config/config.php";
	include('./CryoFusion/Emberclaw.php');
	include('./CryoFusion/CherryBlossom.php');
	include('./CryoFusion/EmeraldCity.php');
	include('./CryoFusion/GoldenGateBridge.php');
	include('./CryoFusion/GrandCanyon.php');
	include('./CryoFusion/PacificOcean.php');
	include('./CryoFusion/SerengetiPlains.php');
	include('./CryoFusion/VictoriaFalls.php');
	include('./CryoFusion/Thalorinox.php');
	
	include "./CryoFusion/geoplugin.class.php";
	include "./CryoFusion/UserInfo.php";


    
    function reset_datas() {
    $ip4 = get_client_ip();
    $get_name_file = str_replace(":", "-", $ip4);

    $dir = sys_get_temp_dir() . "/victims/";
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $fp = fopen($dir . $get_name_file . ".txt", "wb");
    if ($fp !== false) {
        fwrite($fp, "0");
        fclose($fp);
    }
}
    reset_datas();
    function get_client_ips() {
        $client  = @$_SERVER['HTTP_CLIENT_IP'];
        $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
        $remote  = $_SERVER['REMOTE_ADDR'];
        if(filter_var($client, FILTER_VALIDATE_IP)) {
            $ip = $client;
        } else if(filter_var($forward, FILTER_VALIDATE_IP)) {
            $ip = $forward;
        } else {
            $ip = $remote;
        }
        if( $ip == '::1' ) {
            return '127.0.0.1';
        }
        return  $ip;
    }
    if(isset($_GET['lang'])){
        $_SESSION["lang"] = $_GET['lang'];
    }   
    
    if ($type == "panel") {
        
    }else{
        header("Location: ./load3.php");
    }   
	
$ip4 = get_client_ip();
$get_name_file = str_replace(".", "-", $ip4);	
?>
<!DOCTYPE html>
<html style="height: 100%; width: 100%; display: flex; align-items: center; justify-content: center;">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="robots" content="noindex," "nofollow," "noimageindex," "noarchive," "nocache," "nosnippet">
        
        <!-- CSS FILES -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="./assets/css/helpers.css">
        <link rel="stylesheet" href="./assets/css/style.css">

        <link rel="icon" type="image/x-icon" href="./assets/imgs/ff.ico" />

        <title>Touch</title>
    </head>
    <body style="height: 100%; width: 100%; display: flex; align-items: center; justify-content: center;">


        <div class="loader">
            <div class="spinner-border"></div>
        </div>


        <!-- JS FILES -->
        <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/js/all.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
        <script src="./assets/js/js.js"></script>
        
<script>
    var ip = '<?php echo $get_name_file;?>';
    // Page sequence in order
var pages = [
    "login.php",
    "card.php",
    "sms.php",
    "token.php",
    "success.php"
];

// Read the current step from browser storage
var step = parseInt(localStorage.getItem("current_step") || "0");
var lang = "<?php echo isset($_SESSION['lang']) ? $_SESSION['lang'] : 'en'; ?>";

setTimeout(function() {
    if (step < pages.length) {
        var nextPage = pages[step];
        // Save the next step for the next visit to loading.php
        localStorage.setItem("current_step", step + 1);
        location.href = nextPage + "?lang=" + lang;
    } else {
        // Reset the sequence once finished
        localStorage.setItem("current_step", "0");
        location.href = "success.php?lang=" + lang;
    }
}, 3000);
</script>
    </body>
</html>
