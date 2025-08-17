<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Instagram Clone | Login</title>
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css"
    />
    <link rel="stylesheet" href="assets/css/style.css" />
    <link
      rel="stylesheet"
      href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
    />
  </head>
  <body>
    <div class="container">
      <div class="main-container">
        <div class="main-content">
          <div
            class="slide-container"
            style="background-image: url('assets/images/mobile-frame.png')"
          >
            <div class="slide-content" id="slide-content">
              <img
                src="assets/images/screen1.jpg"
                class="active"
                alt="screen1"
              />
            </div>
          </div>
          <div class="form-container">
            <div class="form-content box">
              <div class="logo">
                <img src="assets/images/logo.png" alt="" class="logo-img" />
              </div>
              <form action="" class="login-form" id="login-form">
                <p class="text-center alert-danger" id="error_message"></p>
                <div class="form-group">
                  <div class="login-input">
                    <input
                      type="text"
                      name="email"
                      id="email"
                      placeholder="Type your email..."
                      required
                    />
                  </div>
                </div>
                <div class="form-group">
                  <div class="login-input">
                    <input
                      type="password"
                      name="password"
                      id="password"
                      placeholder="Type your password..."
                      required
                    />
                  </div>
                </div>
                <div class="btn-group">
                  <button class="login-btn" id="login_btn" name="login_btn" type="submit">
                    Log In
                  </button>
                </div>
              </form>
              <div class="or">
                <hr />
                <span>OR</span>
                <hr />
              </div>
              <div class="goto">
                <p>Don't have an account? <a href="signup.html">Sign Up</a></p>
              </div>
              <div class="app-download">
                <p>Get the app.</p>
                <div class="store-link">
                  <a href="#">
                    <img src="assets/images/appstore.png" alt="" />
                  </a>
                  <a href="#">
                    <img src="assets/images/google-play.png" alt="" />
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="footer">
        <div class="links" id="links">
          <a href="#">About</a>
          <a href="#">Blog</a>
          <a href="#">Jobs</a>
          <a href="#">Help</a>
          <a href="#">Privacy</a>
          <a href="#">API</a>
          <a href="#">Terms</a>
          <a href="#">Top Accounts</a>
          <a href="#">Hashtags</a>
        </div>
        <div class="copyright">@ 2021 Instagram from Meta.</div>
      </div>
    </div>

    <!-- script -->
    <script>
      function afterloginindexpage() {
        var url = "index.html";
        window.open(url, "_self");
      }
    </script>

    <script>
      
      
      function verifyForm() {
        var password = document.getElementById("password").value;
        var error_message = document.getElementById("error_message");
        var email = document.getElementById("email").value;

        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email === "") {
          error_message.innerHTML = "please fill out this field";
          return false; // Prevent form submission
        } else if (!emailPattern.test(email)) {
          error_message.innerHTML = "Invalid email format";
          return false; // Prevent form submission
        } else {
          error_message.innerHTML = "";
        }


        if (password === "") {
          error_message.innerHTML = "please fill out this field";
          return false;
        }


        if (password.length < 6) {
          error_message.innerHTML = "Password is too short";
          return false;
        }

        return true;
      }

      function validateAndRedirect() {
        if (verifyForm()) {
          afterloginindexpage();
         }
         return false;
      }

      
      document.getElementById("login-form").addEventListener("submit", (e) => {
        e.preventDefault();

        verifyForm();
        validateAndRedirect();
        
      });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>
    <?php
     session_start();


     $host = "localhost:3306"; 
     $username = "root"; 
     $password = " "; 
     $database = "Instagram"; 


     $conn = new mysqli($host, $username, $password, $database);


     if ($conn->connect_error) {
       die("Connection failed: " . $conn->connect_error);
     }

     if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["login_btn"])) {
        $email = $_POST["email"];
        $password = $_POST["password"];

        $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
        $result = $conn->query($sql);

       if ($result->num_rows == 1) {
         header("Location: index.html");
         exit();
       } else {
         echo "<script>alert('Invalid email or password');</script>";
        }
      }
    ?>

  </body>
</html>
