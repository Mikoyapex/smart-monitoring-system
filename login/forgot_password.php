<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Forgot Password - Smart Monitoring System</title>
  <link rel="stylesheet" href="../assets/css/style.css" />
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f0f4f8;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .forgot-container {
      background: #fff;
      padding: 2rem 3rem;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 400px;
    }

    .forgot-container h2 {
      text-align: center;
      margin-bottom: 1rem;
      color: #333;
    }

    .forgot-container p {
      font-size: 14px;
      color: #666;
      margin-bottom: 1.5rem;
      text-align: center;
    }

    .forgot-container input[type="email"], .forgot-container input[type="text"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 1.5rem;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .forgot-container input[type="radio"] {
      margin-right: 5px;
    }

    .forgot-container button {
      width: 100%;
      padding: 10px;
      background-color: #007bff;
      color: #fff;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .forgot-container button:hover {
      background-color: #0056b3;
    }

    .back-link {
      display: block;
      margin-top: 1rem;
      text-align: center;
      font-size: 14px;
      color: #007bff;
      text-decoration: none;
    }

    .back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="forgot-container">
    <h2>Forgot Password</h2>
    <p>Enter your registered email or phone number and we’ll send you a reset link.</p>
    
    <!-- Form to select reset method (Email or Phone) -->
    <form action="send_reset_link.php" method="POST">
      <label for="reset-method">Choose how you'd like to receive the reset link:</label><br>
      
      <!-- Email Option -->
      <input type="radio" name="reset-method" value="email" id="email" required> Email
      <!-- Phone Option -->
      <input type="radio" name="reset-method" value="phone" id="phone"> Phone Number <br><br>

      <!-- Input for Email or Phone -->
      <div id="email-container">
        <input type="email" name="email" placeholder="Enter your email" required />
      </div>
      <div id="phone-container" style="display: none;">
        <input type="text" name="phone" placeholder="Enter your phone number" />
      </div>

      <button type="submit">Send Reset Link</button>
    </form>

    <a href="login.html" class="back-link">Back to Login</a>
  </div>

  <script>
    // JavaScript to toggle email/phone input visibility based on user selection
    const emailRadio = document.getElementById('email');
    const phoneRadio = document.getElementById('phone');
    const emailContainer = document.getElementById('email-container');
    const phoneContainer = document.getElementById('phone-container');

    emailRadio.addEventListener('change', () => {
      emailContainer.style.display = 'block';
      phoneContainer.style.display = 'none';
    });

    phoneRadio.addEventListener('change', () => {
      phoneContainer.style.display = 'block';
      emailContainer.style.display = 'none';
    });
  </script>
</body>
</html>
