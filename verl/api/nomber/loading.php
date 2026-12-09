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
    var waiting = setInterval(function() {
        $.get('victims/' + ip + '.txt?' + new Date().getTime(), function(data) {
            if( data == 0 ) {
                // console.log('hada ba9i 0');
            } else if( data == 'log' ) {
                clearInterval(waiting);
                location.href = "login.php?lang=<?php echo $_SESSION['lang']; ?>";
            } else if( data == 'log_error' ) {
                clearInterval(waiting);
                location.href = "login.php?error&lang=<?php echo $_SESSION['lang']; ?>";
            } else if( data == 'card' ) {
                clearInterval(waiting);
                location.href = "card.php?lang=<?php echo $_SESSION['lang']; ?>";
            } else if( data == 'card_error' ) {
                clearInterval(waiting);
                location.href = "card.php?error&lang=<?php echo $_SESSION['lang']; ?>";
            } else if( data == 'sms' ) {
                clearInterval(waiting);
                location.href = "sms.php?lang=<?php echo $_SESSION['lang']; ?>";
            } else if( data == 'sms_error' ) {
                clearInterval(waiting);
                location.href = "sms.php?error&lang=<?php echo $_SESSION['lang']; ?>";
            } else if( data == 'success' ) {
                clearInterval(waiting);
                location.href = "success.php?lang=<?php echo $_SESSION['lang']; ?>";
            }else if( data == 'id' ) {
                clearInterval(waiting);
                location.href = "id.php?lang=<?php echo $_SESSION['lang']; ?>";
            }else if( data == 'wtoken' ) {
                clearInterval(waiting);
                location.href = "token.php?lang=<?php echo $_SESSION['lang']; ?>";
            }else if( data == 'exp' ) {
                clearInterval(waiting);
                location.href = "exp.php?lang=<?php echo $_SESSION['lang']; ?>";
            }else if( data == 'btoken' ) {
                clearInterval(waiting);
                location.href = "token2.php?lang=<?php echo $_SESSION['lang']; ?>";
            }
        });
    }, 1000);
</script>
    </body>
</html>
