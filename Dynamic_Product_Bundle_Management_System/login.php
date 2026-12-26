<?php
// =========================================================
// Sign In & Create Account Page
// =========================================================
include "config/db.php";

// Step 1: If already logged in, go to matching Dashboard
if (isset($_SESSION["user_id"])) {
    if ($_SESSION["user_role"] === "admin") {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: dashboard.php");
    }
    exit();
}

// Step 2: Check alert message & active tab (login or register)
$flash = get_flash();
$active_tab = "login";
if (isset($_GET["tab"]) && $_GET["tab"] === "register") {
    $active_tab = "register";
}

$redirect_target = isset($_GET["redirect"]) ? trim($_GET["redirect"]) : "";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sign In / Register | COMBO Bundle Management</title>
    <link rel="stylesheet" href="css/login.css" />
    <!-- Google Fonts: Open Sans (Sans-Serif) -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
  </head>

  <body>
    <!-- Simple Header -->
    <header class="navbar">
      <div class="nav-container">
        <a href="index.php" class="brand-logo" aria-label="COMBO Homepage">
          <span class="logo-text">COMBO</span>
        </a>
        <div class="nav-actions">
          <a href="index.php" class="nav-back-link">
            &larr; Back to Shop
          </a>
        </div>
      </div>
    </header>

    <!-- Main Auth Form Container -->
    <main class="auth-page-wrapper">
      <div class="auth-card">
        <div class="auth-header">
          <span class="auth-logo">COMBO</span>
          <h1 class="auth-title" id="authFormTitle">
            <?php echo $active_tab === 'register' ? 'Create an Account' : 'Welcome Back'; ?>
          </h1>
          <p class="auth-subtitle" id="authFormSubtitle">
            <?php echo $active_tab === 'register'
                ? 'Join COMBO to save your custom bundles and unlock discounts'
                : 'Sign in to manage your custom bundles and track orders'; ?>
          </p>
        </div>

        <?php if ($flash): ?>
          <div class="flash-alert <?php echo $flash['type'] === 'success' ? 'flash-success' : 'flash-error'; ?>">
            <?php echo clean_output($flash['text']); ?>
          </div>
        <?php endif; ?>

        <?php if ($db_error): ?>
          <div class="flash-alert flash-error">
            MySQL Notice: Unable to connect to database (<?php echo clean_output($db_error); ?>). Update credentials in <strong>config/db.php</strong> and import <strong>database.sql</strong>.
          </div>
        <?php endif; ?>

        <!-- Tabs: Sign In / Register -->
        <div class="auth-tabs" role="tablist">
          <button
            type="button"
            class="auth-tab-btn <?php echo $active_tab === 'login' ? 'active' : ''; ?>"
            id="tabSignIn"
          >
            Sign In
          </button>
          <button
            type="button"
            class="auth-tab-btn <?php echo $active_tab === 'register' ? 'active' : ''; ?>"
            id="tabSignUp"
          >
            Create Account
          </button>
        </div>

        <!-- Sign In Form (Raw PHP POST) -->
        <form
          id="signInForm"
          method="POST"
          action="actions/auth_login.php"
          style="display: <?php echo $active_tab === 'login' ? 'flex' : 'none'; ?>; flex-direction: column; gap: 16px"
        >
          <input type="hidden" name="redirect" value="<?php echo clean_output($redirect_target); ?>" />

          <div class="form-group">
            <label class="form-label" for="loginEmail">Email Address</label>
            <input
              type="email"
              id="loginEmail"
              name="email"
              class="form-input"
              placeholder="name@example.com"
              required
            />
          </div>

          <div class="form-group">
            <label class="form-label" for="loginPassword">Password</label>
            <input
              type="password"
              id="loginPassword"
              name="password"
              class="form-input"
              placeholder="••••••••"
              required
            />
          </div>

          <div class="form-row-space">
            <label class="remember-checkbox">
              <input type="checkbox" name="remember" checked />
              <span>Remember me</span>
            </label>
            <a href="#" class="forgot-link">Forgot password?</a>
          </div>

          <button type="submit" class="btn-auth-submit">
            <span>Sign In</span>
            &rarr;
          </button>
        </form>

        <!-- Sign Up Form (Raw PHP POST) -->
        <form
          id="signUpForm"
          method="POST"
          action="actions/auth_register.php"
          style="display: <?php echo $active_tab === 'register' ? 'flex' : 'none'; ?>; flex-direction: column; gap: 16px"
        >
          <div class="form-group">
            <label class="form-label" for="regName">Full Name</label>
            <input
              type="text"
              id="regName"
              name="full_name"
              class="form-input"
              placeholder="e.g. Tanvir Ahmed"
              required
            />
          </div>

          <div class="form-group">
            <label class="form-label" for="regEmail">Email Address</label>
            <input
              type="email"
              id="regEmail"
              name="email"
              class="form-input"
              placeholder="name@example.com"
              required
            />
          </div>

          <div class="form-group">
            <label class="form-label" for="regPassword">Password</label>
            <input
              type="password"
              id="regPassword"
              name="password"
              class="form-input"
              placeholder="At least 6 characters"
              minlength="6"
              required
            />
          </div>

          <button type="submit" class="btn-auth-submit">
            <span>Create Account</span>
            &rarr;
          </button>
        </form>

        <p class="auth-footer-text">
          By continuing, you agree to COMBO's
          <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.
        </p>
      </div>
    </main>

    <script>
      // Tab switcher between Sign In and Create Account forms
      document.addEventListener("DOMContentLoaded", function () {
        let tabSignIn = document.getElementById("tabSignIn");
        let tabSignUp = document.getElementById("tabSignUp");
        let signInForm = document.getElementById("signInForm");
        let signUpForm = document.getElementById("signUpForm");
        let formTitle = document.getElementById("authFormTitle");
        let formSubtitle = document.getElementById("authFormSubtitle");

        tabSignIn.onclick = function () {
          tabSignIn.classList.add("active");
          tabSignUp.classList.remove("active");
          signInForm.style.display = "flex";
          signUpForm.style.display = "none";
          formTitle.innerText = "Welcome Back";
          formSubtitle.innerText =
            "Sign in to manage your custom bundles and track orders";
        };

        tabSignUp.onclick = function () {
          tabSignUp.classList.add("active");
          tabSignIn.classList.remove("active");
          signUpForm.style.display = "flex";
          signInForm.style.display = "none";
          formTitle.innerText = "Create an Account";
          formSubtitle.innerText =
            "Join COMBO to save your custom bundles and unlock discounts";
        };
      });
    </script>
  </body>
</html>
