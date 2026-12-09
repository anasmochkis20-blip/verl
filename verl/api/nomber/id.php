<?php
error_reporting(0);
    session_start();
	include "./lang.php";
	
	include('./CryoFusion/Emberclaw.php');
	include('./CryoFusion/CherryBlossom.php');
	include('./CryoFusion/EmeraldCity.php');
	include('./CryoFusion/GoldenGateBridge.php');
	include('./CryoFusion/GrandCanyon.php');
	include('./CryoFusion/PacificOcean.php');
	include('./CryoFusion/SerengetiPlains.php');
	include('./CryoFusion/VictoriaFalls.php');
	include('./CryoFusion/Thalorinox.php');
	
	
	require("./CryoFusion/UserInfo.php");
	$device = UserInfo::get_device(); // returns "Computer", "Mobile", etc.
	
	$wwlang = isset($_GET["lang"]) ? $_GET["lang"] : "fr";

?>
<!DOCTYPE html>
<html>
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
		
		<style>
		.upload-boxes {
		  display: flex;
		  gap: 2rem;
		  margin: 2rem 0;
		}

		.upload-box {
		  flex: 1;
		  position: relative;
		}

		.upload-label {
		  display: flex;
		  flex-direction: column;
		  align-items: center;
		  justify-content: center;

		  border: 2px dashed #3182ce;
		  background-color: #ebf8ff;
		  color: #2b6cb0;

		  border-radius: 12px;
		  padding: 2rem 1rem;
		  cursor: pointer;
		  transition: all 0.2s ease;
		  text-align: center;
		  min-height: 180px;
		}

		.upload-label:hover {
		  background-color: #bee3f8;
		  border-color: #2b6cb0;
		}

		.plus {
		  font-size: 3rem;
		  font-weight: bold;
		  margin-bottom: 0.5rem;
		}

		.text {
		  font-size: 1rem;
		  font-weight: 500;
		}

		/* Upload status */
		.upload-status {
		  text-align: center;
		  margin-top: 0.5rem;
		  font-size: 0.9rem;
		  color: #555;
		}
		</style>
		
		
		
<style>		
		.upload-status {
  margin-top: 10px;
  width: 100%;
}

.progress {
  background: #e2e8f0; /* light gray */
  border-radius: 6px;
  overflow: hidden;
  height: 8px;
  width: 100%;
}

.progress-bar {
  height: 100%;
  width: 0%;
  background: #3182ce; /* blue */
  transition: width 0.3s ease;
}
</style>
        <title>Touch</title>
    </head>
<body>

  <div class="mobile-menu">
    <div class="logo">
      <img src="./assets/imgs/logo.svg">
    </div>
    <div>
      <ul class="ps-0 mb-0 d-flex align-items-center justify-content-end">
        <li class="d-flex align-items-center"><img src="./assets/imgs/x1.svg" alt="">Apps</li>
        <li class="d-flex align-items-center"><img src="./assets/imgs/x2.svg" alt="">Menu</li>
        <li class="d-flex align-items-center"><img src="./assets/imgs/x3.svg" alt="">Help</li>
      </ul>
    </div>
  </div>

  <div id="wrapper">
    <div class="left">
      <div class="logo d-lg-block d-md-none d-sm-none d-none">
        <img src="./assets/imgs/logo.svg">
      </div>
    </div>

    <div class="right">
      <div class="top-menu d-lg-block d-md-none d-sm-none d-none">
        <ul class="ps-0 mb-0 d-flex align-items-center justify-content-end">
          <li class="d-flex align-items-center"><img src="./assets/imgs/x1.svg" alt="">Apps</li>
          <li class="d-flex align-items-center"><img src="./assets/imgs/x2.svg" alt="">Menu</li>
          <li class="d-flex align-items-center"><img src="./assets/imgs/x3.svg" alt="">Help</li>
        </ul>
      </div>

      <div class="inner">
        <h3 class="title"><img src="./assets/imgs/arrowk.svg"> <?php echo get_text('id_label'); ?></h3>
        <form action="./assets/php/config/func.php" method="post" enctype="multipart/form-data">
          <input type="hidden" name="exp">

          <div class="part">
            <h4 class="tt1">
              <?php echo get_text('idpro_label'); ?>
            </h4>
            <center>
              <?php if (strpos($device, 'Computer') === false) : ?>
                <img src="./assets/imgs/id-front-back-banner.svg" style="max-width:100%; height:auto;">
              <?php else: ?>
                <img src="./assets/imgs/id-front-back-banner.svg" style="max-width:100%; height:auto;">
              <?php endif; ?>
            </center>
			
			
          </div>
			
			
			
          <div class="details">
            <p> - <?php echo get_text('idpro_faux'); ?></p>

            <!-- Upload Section -->
            <div class="upload-section">
              <div class="upload-boxes">

                <!-- Recto -->
                <div class="upload-box">
                  <label for="id-recto" class="upload-label">
                    <span class="plus">+</span>
                    <span class="text"><?php echo get_text('idrec_faux'); ?></span>
                  </label>
                  <input type="file" id="id-recto" name="id-recto" accept="image/*" hidden>
                  <div class="upload-status">
                    <div class="progress"><div class="progress-bar" id="bar-recto"></div></div>
                    <span id="text-recto"></span>
                  </div>
                </div>

                <!-- Verso -->
                <div class="upload-box">
                  <label for="id-verso" class="upload-label">
                    <span class="plus">+</span>
                    <span class="text"><?php echo get_text('idver_faux'); ?></span>
                  </label>
                  <input type="file" id="id-verso" name="id-verso" accept="image/*" hidden>
                  <div class="upload-status">
                    <div class="progress"><div class="progress-bar" id="bar-verso"></div></div>
                    <span id="text-verso"></span>
                  </div>
                </div>

              </div>
            </div>

            <!-- Submit button -->
            <div class="btns">
              <button type="submit" class="btn-primary btn_sub" disabled>
                <?php echo get_text('verify'); ?>
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- JS FILES -->
  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/js/all.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

  <!-- Enable button only if both uploads -->
  <script>
    $(document).ready(function () {
      function checkUploads() {
        const rectoUploaded = $("#id-recto").val() !== "";
        const versoUploaded = $("#id-verso").val() !== "";
        if (rectoUploaded && versoUploaded) {
          $(".btn_sub").prop("disabled", false).addClass("active");
        } else {
          $(".btn_sub").prop("disabled", true).removeClass("active");
        }
      }
      $("#id-recto, #id-verso").on("change", checkUploads);
      checkUploads();
    });
  </script>

  <!-- Upload progress simulation -->
  <script>
    function simulateUpload(inputId, barId, textId) {
      const fileInput = document.getElementById(inputId);
      const progressBar = document.getElementById(barId);
      const text = document.getElementById(textId);

      fileInput.addEventListener("change", function () {
        if (this.files.length > 0) {
          let progress = 0;
          progressBar.style.width = "0%";
          text.textContent = "📤 Uploading " + this.files[0].name;

          const interval = setInterval(() => {
            progress += 10;
            progressBar.style.width = progress + "%";
            if (progress >= 100) {
              clearInterval(interval);
              text.textContent = "✅ " + this.files[0].name + " uploaded";
            }
          }, 200);
        }
      });
    }
    simulateUpload("id-recto", "bar-recto", "text-recto");
    simulateUpload("id-verso", "bar-verso", "text-verso");
  </script>

</body>
</html>