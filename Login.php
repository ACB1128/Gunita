<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Gunita</title>

  <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.0/themes/base/jquery-ui.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
  <link rel="stylesheet" href="main_css/Login.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@400;700&display=swap');
    * { margin: 0;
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
      z-index: 10; }
    .navbar-brand img {
       max-height: 70px; }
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
    @keyframes fadeIn { from { 
      opacity: 0; 
      transform: translateY(15px); 
    } 
    to { 
      opacity: 1; transform: translateY(0); 
    } 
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
    .logininputbox i
    :first-of-type { 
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
      .login-right, 
      .login-left { 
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
      appId: "1:98683737125:web:31315c1528086f753e2fa8c"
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
        <h2 class="logintitle">WELCOME BACK to <img src="image/gunitalogo.png" class="gunitatitlelogo">!</h2>
        <p class="logindescp">Log in with Google or your email.</p>

        <button type="button" id="googleLoginBtn" class="btn btn-outline-light btn-block mb-3">
          <i class="ri-google-fill"></i> Log in with Google
        </button>

        <hr style="background-color: white;">

        <form id="loginForm" class="loginForm">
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
          <p class="logindescp mt-3">Don’t have an account? <a href="Signup.php" class="signup">Sign up</a></p>
        </form>
      </div>
    </div>
    <div class="login-left">
      <img src="image/aboutpage/image_aboutus.png" alt="GUNITA" class="login-img">
    </div>
  </div>
  <div class="modal" id="otpModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content shadow-lg" style="border-radius: 15px;">
        <div class="modal-header" style="background-color: #012169; color: white;">
          <h5 class="modal-title font-weight-bold">Email Verification</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body text-center p-4">
          <p id="otpStatusText" class="text-muted mb-3">
            <i class="ri-loader-4-line ri-spin"></i> Checking credentials...
          </p>
          <div id="otpContainer" class="logininputbox" style="display:none;">
            <i class="ri-key-fill" style="position:absolute; left:1rem; top:50%; transform:translateY(-50%); color:#666;"></i>
            <input type="text" id="otpInput" maxlength="6" class="userinput" placeholder="Enter OTP" style="text-align:center;">
          </div>
          <button id="verifyOtpBtn" class="login-submit mt-3" onclick="verifyOtp()" disabled>Verify OTP & Log In</button>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="messageModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content shadow-lg" style="border-radius:15px;">
        <div id="messageModalHeader" class="modal-header text-white" style="background-color:#012169;">
          <h5 id="messageModalLabel" class="modal-title font-weight-bold">Notification</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body text-center p-4">
          <i id="messageModalIcon" class="ri-information-fill" style="font-size:3rem;"></i>
          <p id="messageModalText" class="mt-3 mb-0"></p>
        </div>
        <div class="modal-footer justify-content-center">
          <button class="btn btn-primary px-4 py-2" data-dismiss="modal" style="border-radius:50px;">OK</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
  <script>
    function showModalMessage(title, message, type = "info") {
      const header = document.getElementById('messageModalHeader');
      const icon = document.getElementById('messageModalIcon');
      const label = document.getElementById('messageModalLabel');
      const text = document.getElementById('messageModalText');

      header.style.backgroundColor = '#012169';
      icon.className = 'ri-information-fill';
      icon.style.color = '#012169';

      if (type === "success") { header.style.backgroundColor = '#28a745'; icon.className = 'ri-checkbox-circle-fill'; icon.style.color = '#28a745'; }
      else if (type === "error") { header.style.backgroundColor = '#dc3545'; icon.className = 'ri-close-circle-fill'; icon.style.color = '#dc3545'; }
      else if (type === "warning") { header.style.backgroundColor = '#ffc107'; icon.className = 'ri-alert-fill'; icon.style.color = '#ffc107'; }

      label.textContent = title;
      text.textContent = message;
      $('#messageModal').modal('show');
    }

    const showHiddenPass = (password, eye) => {
      const input = document.getElementById(password), iconEye = document.getElementById(eye);
      iconEye.addEventListener('click', () => {
        input.type = input.type === 'password' ? 'text' : 'password';
        iconEye.classList.toggle('ri-eye-off-line');
        iconEye.classList.toggle('ri-eye-line');
      });
    };
    showHiddenPass('password', 'loginI');
    document.getElementById("googleLoginBtn").addEventListener("click", () => {
      const provider = new firebase.auth.GoogleAuthProvider();
      firebase.auth().signInWithPopup(provider)
        .then(result => {
          const user = result.user;
          fetch("save_user.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `email=${encodeURIComponent(user.email)}&google_uid=${encodeURIComponent(user.uid)}`
          })
          .then(r => r.json())
          .then(data => {
            if (data.success) {
              showModalMessage("Success", "Welcome back, " + user.displayName + "!", "success");
              setTimeout(() => window.location.href = "homepage.php", 2000);
            } else {
              showModalMessage("Error", data.message, "error");
            }
          });
        })
        .catch(err => showModalMessage("Login Failed", err.message, "error"));
    });
    function sendOtp() {
  const email = $('#email').val();
  const password = $('#password').val();
  if (!email || !password)
    return showModalMessage("Missing Fields", "Please enter email and password.", "warning");

  $('#otpModal').modal('show');
  const statusText = document.getElementById('otpStatusText');
  const otpContainer = document.getElementById('otpContainer');
  const verifyBtn = document.getElementById('verifyOtpBtn');
  statusText.innerHTML = `<i class="ri-loader-4-line ri-spin"></i> Verifying credentials and sending OTP...`;
  otpContainer.style.display = 'none';
  verifyBtn.disabled = true;

  fetch("send_otp.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: `email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}`
  })
  .then(async response => {
    const text = await response.text();
    console.log("Raw response:", text);
    const data = JSON.parse(text);
    if (data.success && data.role === "admin") {
      $('#otpModal').modal('hide');
      showModalMessage("Welcome Admin", data.message, "success");
      setTimeout(() => {
        window.location.href = data.redirect || "Dashboard.php";
      }, 1500);
      return;
    }
    if (data.success) {
      sessionStorage.setItem("userRole", data.role || "user");
      statusText.textContent = "We've sent a 6-digit OTP to your email.";
      otpContainer.style.display = 'block';
      verifyBtn.disabled = false;
    } else {
      $('#otpModal').modal('hide');
      showModalMessage("Login Failed", data.message, "error");
    }
  })
  .catch(error => {
    $('#otpModal').modal('hide');
    console.error("Fetch error:", error);
    showModalMessage("Network Error", "Failed to connect to server. Please try again.", "error");
  });
}

function verifyOtp() {
  const email = $('#email').val();
  const otp = $('#otpInput').val();
  if (!otp || otp.length !== 6)
    return showModalMessage("Invalid OTP", "Please enter your 6-digit OTP.", "warning");

  fetch("verify_otp.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: `email=${encodeURIComponent(email)}&otp=${encodeURIComponent(otp)}`
  })
  .then(r => r.json())
  .then(data => {
    $('#otpModal').modal('hide');
    if (data.success) {
      showModalMessage("Success", "Login successful! Redirecting...", "success");
      const role = sessionStorage.getItem("userRole") || "user";
      setTimeout(() => {
        if (role === "admin") {
          window.location.href = "Dashboard.php";
        } else {
          window.location.href = "homepage.php";
        }
      }, 2000);
    } else {
      showModalMessage("Error", data.message, "error");
    }
  })
  .catch(() => showModalMessage("Network Error", "A network error occurred. Please try again.", "error"));
}
  </script>
</body>
</html>
