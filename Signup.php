<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gunita</title>
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.0/themes/base/jquery-ui.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css"
        integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
  <link rel="stylesheet" href="main_css/Login.css">

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@400;700&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body, html {
      height: 100%;
      overflow: hidden;
      background: #f8f4e3;
      font-family: "Montserrat", sans-serif;
    }

    .navbar {
      background: #012169;
      font-size: 20px;
      padding: 0.5rem 1rem;
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 10;
    }

    .navbar-brand img {
      max-height: 70px;
    }

    .navbar-dark .navbar-nav .nav-link {
      color: #F0BA22 !important;
      font-family: "Libre Baskerville", serif;
      font-weight: 700;
      margin: 0 10px;
      transition: color 0.3s ease;
    }

    .navbar-dark .navbar-nav .nav-link:hover {
      color: white !important;
    }

    .login-wrapper {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      padding-top: 100px;
      gap: 2rem;
      overflow: hidden;
    }

    .login-right, .login-left {
      flex: 1;
      max-width: 550px;
      height: 75vh;
      border-radius: 25px;
      overflow: hidden;
      box-shadow: 0 10px 35px rgba(0, 0, 0, 0.2);
    }

    .login-left {
      position: relative;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-left img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .login-left::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(1, 33, 105, 0.35);
    }

    .login-right {
      background: linear-gradient(160deg, #012169 25%, #001b57 60%, #f0ba22 130%);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 3rem;
      color: white;
    }

    .login-box {
      width: 100%;
      max-width: 380px;
      text-align: center;
      animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(15px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .logintitle {
      font-size: 1.9rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
    }

    .gunitatitlelogo {
      height: 55px;
      width: 130px;
      margin-left: 5px;
    }

    .logindescp {
      font-size: 1rem;
      color: #f1f1f1;
      margin-bottom: 1.5rem;
    }

    .logininputbox {
      position: relative;
      margin-bottom: 1rem;
    }

    .logininputbox i:first-of-type {
      position: absolute;
      top: 50%;
      left: 1rem;
      transform: translateY(-50%);
      color: #555;
      font-size: 1.2rem;
      pointer-events: none;
    }

    #loginI {
      position: absolute;
      top: 50%;
      right: 1rem;
      transform: translateY(-50%);
      font-size: 1.2rem;
      color: #666;
      cursor: pointer;
      z-index: 10;
      pointer-events: auto;
      transition: all 0.25s ease;
    }

    #loginI:hover {
      color: #f0ba22;
      transform: translateY(-50%) scale(1.1);
    }

    .userinput {
      width: 100%;
      border: 1px solid #ccc;
      border-radius: 50px;
      padding: 0.9rem 3.2rem 0.9rem 2.8rem;
      font-size: 1rem;
      outline: none;
      transition: all 0.3s ease;
    }

    .userinput:focus {
      border-color: #f0ba22;
      box-shadow: 0 0 8px rgba(240, 186, 34, 0.4);
    }

    .btn-outline-light {
      color: #fff;
      border: 2px solid #fff;
      border-radius: 50px;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .btn-outline-light:hover {
      background: white;
      color: #012169;
    }

    .login-submit {
      width: 100%;
      padding: 0.9rem;
      background: #f0ba22;
      border: none;
      border-radius: 50px;
      color: #012169;
      font-weight: 700;
      margin-top: 10px;
      transition: all 0.3s ease;
    }

    .login-submit:hover {
      background: #fff;
      color: #000;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .signup {
      color: #FFD700;
      font-weight: 600;
      text-decoration: none;
    }

    .signup:hover {
      text-decoration: underline;
    }

    @media (max-width: 992px) {
      .login-wrapper {
        flex-direction: column-reverse;
        padding-top: 120px;
        gap: 1.5rem;
      }

      .login-right, .login-left {
        width: 90%;
        height: auto;
      }

      .login-left {
        height: 250px;
      }

      html, body {
        overflow-y: auto;
      }
    }
  </style>

  <script src="https://www.gstatic.com/firebasejs/11.0.1/firebase-app-compat.js"></script>
  <script src="https://www.gstatic.com/firebasejs/11.0.1/firebase-auth-compat.js"></script>
  <script>
    const firebaseConfig = {
      apiKey: "AIzaSyDjHyzBXO4zbMbQPK4BQdkP9Pw3d_VbVcI",
      authDomain: "gunita-ee0aa.firebaseapp.com",
      projectId: "gunita-ee0aa",
      storageBucket: "gunita-ee0aa.appspot.com",
      messagingSenderId: "98683737125",
      appId: "1:98683737125:web:31315c1528086f753e2fa8c",
      measurementId: "G-6E2Y85YJ1K"
    };
    firebase.initializeApp(firebaseConfig);
  </script>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="whole-nav container-fluid d-flex justify-content-between align-items-center">
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown">
        <span class="navbar-toggler-icon"></span>
      </button>
      <a class="navbar-brand mx-auto" href="homepage.php">
        <img src="image/gunitalogo.png" alt="Logo" style="height: 80px;">
      </a>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
                <ul class="navbar-nav d-flex flex-lg-row align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="homepage.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="Collections.html">Collections</a></li>
                    <li class="nav-item"><a class="nav-link" href="aboutus.html">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="varieties.php">Varieties</a></li>
                    <li class="nav-item"><a class="nav-link" href="cart.php"><img src="image/navbar/cart.png" width="28"
                                height="28" alt=""></a></li>
                    <li class="nav-item"><a class="nav-link" href="profile.php"><img src="image/navbar/user.png" width="28"
                                height="28" alt=""></a></li>
                </ul>
            </div>
    </div>
  </nav>
  <div class="login-wrapper">
    <div class="login-right">
      <div class="login-box">
        <h2 class="logintitle">WELCOME to <img src="image/gunitalogo.png" class="gunitatitlelogo">!</h2>
        <p class="logindescp">Sign in with Google or sign up below!</p>
        <button type="button" id="googleLoginBtn" class="btn btn-outline-light btn-block mb-3">
          <i class="ri-google-fill"></i> Sign in with Google
        </button>

        <hr style="background-color: white;">
        <form id="signupForm" class="loginForm">
          <div class="logininputbox">
            <i class="ri-user-fill"></i>
            <input type="text" id="name" placeholder="Enter Username" required class="userinput">
          </div>

          <div class="logininputbox">
            <i class="ri-mail-line"></i>
            <input type="email" id="email" placeholder="Enter email" required class="userinput">
          </div>

          <div class="logininputbox">
            <i class="ri-lock-fill"></i>
            <input type="password" id="password" placeholder="Enter Password" required class="userinput">
            <i class="ri-eye-line" id="loginI"></i>
          </div>

          <button type="button" class="login-submit" onclick="sendOtp()">Send OTP</button>

          <p class="logindescp mt-3">
            Already have an account? <a href="Login.php" class="signup">Log In</a>
          </p>
        </form>
      </div>
    </div>

    <div class="login-left">
      <img src="image/aboutpage/image_aboutus.png" alt="GUNITA" class="login-img">
    </div>
  </div>
  <div class="modal" id="otpModal" tabindex="-1" role="dialog" aria-labelledby="otpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content shadow-lg" style="border-radius: 15px;">
        <div class="modal-header" style="background-color: #012169; color: white;">
          <h5 class="modal-title font-weight-bold" id="otpModalLabel">Email Verification</h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body text-center p-4">
          <p id="otpStatusText" class="text-muted mb-3">
            <i class="ri-loader-4-line ri-spin"></i> Sending OTP... please wait.
          </p>

          <div id="otpContainer" class="logininputbox" style="position: relative; display: none;">
            <i class="ri-key-fill" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #666;"></i>
            <input type="text" id="otpInput" placeholder="Enter OTP" class="userinput" maxlength="6"
              style="border-radius: 50px; padding: 0.9rem 2.8rem; text-align: center; width: 100%;">
          </div>

          <button id="verifyOtpBtn" class="login-submit mt-3" onclick="verifyOtp()" 
            style="width: 100%; border-radius: 50px;" disabled>
            Verify OTP & Sign Up
          </button>
        </div>
      </div>
    </div>
  </div>
<div class="modal fade" id="googleSuccessModal" tabindex="-1" role="dialog" aria-labelledby="googleSuccessModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content shadow-lg" style="border-radius: 15px; border: 2px solid #012169;">
      <div class="modal-header" style="background-color: #012169; color: white;">
        <h5 class="modal-title font-weight-bold" id="googleSuccessModalLabel">Success</h5>
      </div>
      <div class="modal-body text-center" style="padding: 2rem;">
        <i class="ri-checkbox-circle-fill" style="font-size: 3rem; color: #28a745;"></i>
        <h5 class="mt-3">Successfully Signed In!</h5>
        <p class="text-muted mb-4">Welcome back to <strong>GUNITA</strong>! Click OK to continue to the homepage.</p>
        <button id="googleSuccessOkBtn" class="btn btn-primary px-4 py-2" style="border-radius: 50px; background-color: #012169; border: none;">
          OK
        </button>
      </div>
    </div>
  </div>
</div>
 <div class="modal fade" id="messageModal" tabindex="-1" role="dialog" aria-labelledby="messageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content shadow-lg" style="border-radius: 15px;">
        <div id="messageModalHeader" class="modal-header text-white" style="background-color: #012169;">
          <h5 class="modal-title font-weight-bold" id="messageModalLabel">Notification</h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body text-center p-4">
          <i id="messageModalIcon" class="ri-information-fill" style="font-size: 3rem;"></i>
          <p id="messageModalText" class="mt-3 mb-0"></p>
        </div>
        <div class="modal-footer justify-content-center">
          <button type="button" class="btn btn-primary px-4 py-2" data-dismiss="modal" style="border-radius: 50px;">OK</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.0.0/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>

<script>
  const auth = firebase.auth();
  function showModalMessage(title, message, type = "info") {
    const header = document.getElementById('messageModalHeader');
    const icon = document.getElementById('messageModalIcon');
    const label = document.getElementById('messageModalLabel');
    const text = document.getElementById('messageModalText');
    header.style.backgroundColor = '#012169';
    icon.className = 'ri-information-fill';
    icon.style.color = '#012169';
    if (type === "success") {
      header.style.backgroundColor = '#28a745';
      icon.className = 'ri-checkbox-circle-fill';
      icon.style.color = '#28a745';
    } else if (type === "error") {
      header.style.backgroundColor = '#dc3545';
      icon.className = 'ri-close-circle-fill';
      icon.style.color = '#dc3545';
    } else if (type === "warning") {
      header.style.backgroundColor = '#ffc107';
      icon.className = 'ri-alert-fill';
      icon.style.color = '#ffc107';
    }

    label.textContent = title;
    text.textContent = message;

    $('#messageModal').modal('show');
  }
  const showHiddenPass = (password, eye) => {
    const input = document.getElementById(password),
          iconEye = document.getElementById(eye);
    iconEye.addEventListener('click', () => {
      input.type = input.type === 'password' ? 'text' : 'password';
      iconEye.classList.toggle('ri-eye-off-line');
      iconEye.classList.toggle('ri-eye-line');
    });
  };
  showHiddenPass('password', 'loginI');
  document.getElementById("googleLoginBtn").addEventListener("click", () => {
    const provider = new firebase.auth.GoogleAuthProvider();
    auth.signInWithPopup(provider)
      .then(result => {
        const user = result.user;
        fetch("save_user.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: `username=${encodeURIComponent(user.displayName)}&email=${encodeURIComponent(user.email)}&google_uid=${encodeURIComponent(user.uid)}&profile_picture=${encodeURIComponent(user.photoURL)}`
        })
        .then(res => res.json())
        .then(() => {
          $('#googleSuccessModal').modal('show');
          document.querySelector('#googleSuccessModal h5.mt-3').textContent = `Welcome, ${user.displayName}!`;
          document.querySelector('#googleSuccessModal p.text-muted').innerHTML =
            `You have successfully signed in to <strong>GUNITA</strong>. Click OK to continue to the homepage.`;
          document.getElementById('googleSuccessOkBtn').addEventListener('click', () => {
            $('#googleSuccessModal').modal('hide');
            window.location.href = "homepage.php";
          });
        })
        .catch(err => {
          console.error("Error saving user:", err);
          showModalMessage("Error", "Could not save your Google account. Redirecting to homepage.", "error");
          setTimeout(() => window.location.href = "homepage.php", 2500);
        });
      })
      .catch(error => {
        console.error("Login failed:", error);
        showModalMessage("Login Failed", "Google login failed. Please try again.", "error");
      });
  });
  function sendOtp() {
    const email = document.getElementById('email').value;
    if (!email) return showModalMessage("Missing Email", "Please enter your email address before proceeding.", "warning");

    $('#otpModal').modal('show');
    const statusText = document.getElementById('otpStatusText');
    const otpContainer = document.getElementById('otpContainer');
    const verifyBtn = document.getElementById('verifyOtpBtn');
    statusText.innerHTML = `<i class="ri-loader-4-line ri-spin"></i> Sending OTP... please wait.`;
    otpContainer.style.display = 'none';
    verifyBtn.disabled = true;

    fetch('send_otp_signup.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      credentials: 'same-origin',
      body: 'email=' + encodeURIComponent(email)
    })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        statusText.textContent = "We've sent a 6-digit OTP to your email. Please enter it below to complete your registration.";
        otpContainer.style.display = 'block';
        verifyBtn.disabled = false;
      } else {
        $('#otpModal').modal('hide');
        if (data.message.includes("already registered")) {
          showModalMessage("Account Exists", data.message, "warning");
          setTimeout(() => window.location.href = "Login.php", 3000);
        } else {
          showModalMessage("Error", data.message, "error");
        }
      }
    })
    .catch(err => {
      $('#otpModal').modal('hide');
      console.error(err);
      showModalMessage("Network Error", "Error sending OTP. Please try again.", "error");
    });
  }
  function verifyOtp() {
    const otp = document.getElementById('otpInput').value;
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    if (!otp || !email || !password || !name) {
      showModalMessage("Incomplete Details", "Please fill in all fields before verifying OTP.", "warning");
      return;
    }

    fetch('verify_otp.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      credentials: 'same-origin',
      body: `email=${encodeURIComponent(email)}&otp=${encodeURIComponent(otp)}&password=${encodeURIComponent(password)}&username=${encodeURIComponent(name)}`
    })
    .then(r => r.json())
    .then(data => {
      $('#otpModal').modal('hide');
      if (data.success) {
        showModalMessage("Success", data.message + " You can now log in to your account.", "success");
        setTimeout(() => window.location.href = "Login.php", 2500);
      } else {
        showModalMessage("Invalid OTP", data.message || "Please try again.", "error");
      }
    })
    .catch(err => {
      console.error("Error verifying OTP:", err);
      showModalMessage("Network Error", "A network error occurred. Check your console.", "error");
    });
  }
</script>

</body>
</html>