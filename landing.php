






<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TheraCare Landing Page</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.lordicon.com/lordicon.js"></script>
  <style>
    body {
      font-family: 'Roboto', sans-serif;
      background-color: #0f172a;
      color: #0f172a;
    }
    html {
      scroll-behavior: smooth;
    }
    .hero-background {
      position: relative;
      min-height: 100vh;
      overflow: hidden;
      isolation: isolate;
    }
    .hero-background::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image: url('standrew1.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      transform: scale(1.05);
      filter: blur(14px);
      z-index: 0;
    }
    .hero-background::after {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(15, 23, 42, 0.35);
      z-index: 1;
    }
    .glass-card {
      position: relative;
      z-index: 2;
      background: rgba(255, 255, 255, 0.7);
      border-radius: 1.75rem;
      border: 1px solid rgba(15, 23, 42, 0.1);
      box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
    }
    .hamburger-icon {
      transition: transform 0.3s ease-in-out, opacity 0.3s ease-in-out;
    }
    .rotate-90 {
      transform: rotate(90deg);
    }
    .swal2-input {
      margin: 0.5em 0;
      padding: 0.625em;
      width: 100%;
      box-sizing: border-box;
      border: 1px solid #ddd;
      border-radius: 4px;
      font-size: 1em;
    }
    
    /* Button hover animations */
    #get-started-btn,
    #login-btn {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      transform: scale(1);
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    
    #get-started-btn:hover,
    #login-btn:hover {
      background-color: #1e40af;
      transform: scale(1.05);
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    
    #get-started-btn:active,
    #login-btn:active {
      transform: scale(0.98);
      background-color: #1e3a8a;
    }
    
    /* Slide-in animations */
    @keyframes slideInFromLeft {
      from {
        opacity: 0;
        transform: translateX(-100px) translateY(-1rem);
      }
      to {
        opacity: 1;
        transform: translateX(0) translateY(-1rem);
      }
    }
    
    @media (min-width: 768px) {
      @keyframes slideInFromLeft {
        from {
          opacity: 0;
          transform: translateX(-100px) translateY(-2rem);
        }
        to {
          opacity: 1;
          transform: translateX(0) translateY(-2rem);
        }
      }
    }
    
    @keyframes slideInFromRight {
      from {
        opacity: 0;
        transform: translateX(100px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }
    
    .hero-text-content {
      animation: slideInFromLeft 0.8s ease-out forwards;
      opacity: 0;
    }
    
    .hero-image-content {
      position: relative;
      animation: slideInFromRight 0.8s ease-out forwards;
      opacity: 0;
      animation-delay: 0.2s;
    }
    
    /* Mobile - animation already handles positioning */
    
    /* Desktop positioning - combine with animation end state */
    @media (min-width: 768px) {
      @keyframes slideInFromRightDesktop {
        from {
          opacity: 0;
          transform: translateX(calc(100px - 5rem)) translateY(calc(80px - 9rem));
        }
        to {
          opacity: 1;
          transform: translateX(-5rem) translateY(calc(80px - 9rem));
        }
      }
      .hero-image-content {
        animation-name: slideInFromRightDesktop;
      }
    }
    
    @media (min-width: 1024px) {
      @keyframes slideInFromRightLarge {
        from {
          opacity: 0;
          transform: translateX(calc(100px - 5rem)) translateY(calc(128px - 9rem));
        }
        to {
          opacity: 1;
          transform: translateX(-5rem) translateY(calc(128px - 9rem));
        }
      }
      .hero-image-content {
        animation-name: slideInFromRightLarge;
      }
    }
  </style>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          animation: {
            'bounce-short': 'bounce-short 0.3s ease-out'
          },
          keyframes: {
            'bounce-short': {
              '0%': { transform: 'scaleY(0.95)' },
              '50%': { transform: 'scaleY(1.03)' },
              '100%': { transform: 'scaleY(1)' }
            }
          }
        }
      }
    };
  </script>
</head>
<body class="bg-gray-900">
  <div class="hero-background flex flex-col">
    <div class="relative z-10 flex-1 p-4 sm:p-6 md:p-12 lg:p-20">
      <div class="glass-card w-full flex flex-col gap-12 p-6 sm:p-8 md:p-10">
        <!-- NAVIGATION -->
        <div class="relative">
          <nav class="flex justify-between items-center relative z-20 text-blue-900">
            <!-- Left Nav -->
            <div class="flex items-center space-x-6">
              <button id="menu-btn" class="md:hidden text-blue-900 text-2xl focus:outline-none">
                <i id="hamburger-icon" class="fas fa-bars hamburger-icon"></i>
              </button>
              <div class="hidden md:flex space-x-6">
                <a href="#contact" class="font-semibold hover:text-blue-700">About</a>
                <a href="#contact" class="font-semibold hover:text-blue-700">Contact Us</a>
              </div>
            </div>

            <!-- Center Logo -->
            <div class="text-3xl font-bold mx-auto md:mx-0 text-blue-900">
              TheraCare
            </div>

            <!-- Right Button -->
            <div class="hidden md:flex">
              <button id="login-btn" class="bg-blue-900 text-white font-semibold py-2 px-5 rounded-full">
                Log In
              </button>
            </div>
          </nav>

          <!-- Mobile Menu -->
          <div id="mobile-menu" class="hidden absolute top-full left-0 mt-4 bg-white/95 w-48 flex flex-col items-start px-6 py-4 md:hidden z-10 transition-all duration-300 ease-out transform scale-y-0 opacity-0 origin-top rounded-2xl shadow-2xl backdrop-blur">
            <a href="#contact" class="text-blue-900 font-semibold py-2">About</a>
            <a href="#contact" class="text-blue-900 font-semibold py-2">Contact Us</a>
            <button id="login-btn-mobile" class="mt-2 w-full bg-blue-900 text-white py-2 rounded-full">Log In</button>
          </div>
        </div>

        <!-- HERO SECTION -->
        <div class="flex flex-col items-center text-center md:text-left md:items-start md:flex-row md:justify-start gap-10 md:gap-6 lg:gap-10">
          <div class="max-w-3xl hero-text-content mt-6 md:mt-10">
            
            <h1 class="text-4xl md:text-5xl font-bold text-blue-900 mb-6 leading-tight">
              Life-changing care for anxiety and depression
            </h1>
            <p class="text-lg text-blue-900 mb-8">
              It gets much better from here. Get help that works and lasts - from the best in online therapy and psychiatry.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 mt-4">
              <button id="get-started-btn" class="bg-blue-900 text-white font-semibold py-3 px-8 rounded-full">
                  Get Started
                </button>
              </div>
          </div>
          <div class="mt-6 md:mt-0 text-blue-900/80 text-sm max-w-xs md:text-right hero-image-content md:ml-32 lg:ml-80 xl:ml-96">
            <img src="theracarelogo.png" alt="TheraCare Logo" class="w-48 md:w-60 h-auto object-contain drop-shadow-2xl transform scale-125 md:scale-150 origin-center" />
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- FOOTER -->
  <?php include 'footer.php'; ?>

  <!-- Toggle Script -->
  <script>
    const menuBtn = document.getElementById('menu-btn');
    const hamburgerIcon = document.getElementById('hamburger-icon');
    const mobileMenu = document.getElementById('mobile-menu');
    let isMenuOpen = false;

    function closeMenu() {
      if (isMenuOpen) {
        isMenuOpen = false;
        hamburgerIcon.classList.remove('fa-chevron-down', 'rotate-90');
        hamburgerIcon.classList.add('fa-bars');
        mobileMenu.classList.remove('scale-y-100', 'opacity-100');
        mobileMenu.classList.add('scale-y-0', 'opacity-0');
        setTimeout(() => {
          mobileMenu.classList.add('hidden');
        }, 300);
      }
    }

    function openMenu() {
      isMenuOpen = true;
      hamburgerIcon.classList.remove('fa-bars');
      hamburgerIcon.classList.add('fa-chevron-down', 'rotate-90');
      mobileMenu.classList.remove('hidden');
      setTimeout(() => {
        mobileMenu.classList.remove('scale-y-0', 'opacity-0');
        mobileMenu.classList.add('scale-y-100', 'opacity-100', 'animate-bounce-short');
      }, 10);
    }

    // Toggle menu on hamburger click
    menuBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      if (isMenuOpen) {
        closeMenu();
      } else {
        openMenu();
      }
    });

    // Close menu when clicking on menu links
    const menuLinks = mobileMenu.querySelectorAll('a, button');
    menuLinks.forEach(link => {
      link.addEventListener('click', () => {
        closeMenu();
      });
    });

    // Close menu when clicking outside
    document.addEventListener('click', (e) => {
      if (isMenuOpen && !mobileMenu.contains(e.target) && !menuBtn.contains(e.target)) {
        closeMenu();
      }
    });

    // Close menu when clicking on other buttons (Login, Get Started)
    document.getElementById('get-started-btn').addEventListener('click', () => {
      closeMenu();
    });
    
    document.getElementById('login-btn').addEventListener('click', () => {
      closeMenu();
    });
    
    const mobileLoginBtn = document.getElementById('login-btn-mobile');
    if (mobileLoginBtn) {
      mobileLoginBtn.addEventListener('click', () => {
        closeMenu();
        showLoginPopup();
      });
    }

    // Close menu on window resize (if switching to desktop)
    window.addEventListener('resize', () => {
      if (window.innerWidth >= 768) { // md breakpoint
        closeMenu();
      }
    });
  </script>

  <!-- SweetAlert Login -->
 <script>
// SweetAlert Login
// SweetAlert Login
function showLoginPopup() {
    Swal.fire({
        title: 'TheraCare Login',
        html: ` 
            <input type="text" id="username" class="swal2-input" placeholder="Student/Staff ID" />
            <div class="relative">
                <input type="password" id="password" class="swal2-input pr-10" placeholder="Password" />
                <i id="toggle-password" class="fas fa-eye" style="position: absolute; top: 50%; right: 30px; transform: translateY(-50%); cursor: pointer;"></i>
            </div>
            <div class="text-sm mt-2 text-right">
                <a href="#" onclick="showForgotPasswordPopup(); return false;" class="text-blue-600 hover:underline">Forgot password?</a>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Login',
        cancelButtonText: 'Cancel',
        customClass: {
    confirmButton: 'bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded mr-6',
    cancelButton: 'bg-gray-300 hover:bg-gray-400 text-black px-4 py-2 rounded'
  },
  buttonsStyling: false, // IMPORTANT: disables default styles so your custom classes apply
        focusConfirm: false,
        allowOutsideClick: false,
        didOpen: () => {
            const toggle = Swal.getPopup().querySelector('#toggle-password');
            const passwordInput = Swal.getPopup().querySelector('#password');

            // Toggle password visibility on eye icon click
            toggle.addEventListener('click', () => {
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    toggle.classList.remove('fa-eye');
                    toggle.classList.add('fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    toggle.classList.remove('fa-eye-slash');
                    toggle.classList.add('fa-eye');
                }
            });
        },
        preConfirm: () => {
            const username = Swal.getPopup().querySelector('#username').value;
            const password = Swal.getPopup().querySelector('#password').value;

            if (!username || !password) {
                Swal.showValidationMessage('Please enter both ID and password');
                return false;
            }

            return { username, password };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading indicator while authenticating
            Swal.fire({
                title: 'Authenticating...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // AJAX login request to login_handler.php
            fetch('login_handler.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `username=${encodeURIComponent(result.value.username)}&password=${encodeURIComponent(result.value.password)}`,
                credentials: 'include' // Important for session cookies
            })
            .then(response => response.json())
            .then(data => {
    if (data.status === 'success') {
        // Close the authenticating Swal if it's still open
        Swal.close(); // Close any ongoing alert

        // Check if the user is using the default password
        if (data.is_default_password) {
            Swal.fire({
    title: 'Change Your Password',
    text: 'It looks like you are using the temporary password. Please set a new password.',
    icon: 'warning',
    confirmButtonText: 'Continue',
    customClass: {
    confirmButton: 'bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded mr-2', // add margin-right

  },
}).then(() => {
    Swal.fire({
        title: 'Set New Password',
        html: `
           <div style="position: relative;">
                <input type="password" id="new-password" class="swal2-input pr-10" placeholder="New Password" style="padding-right: 2.5rem;" />
                <i id="toggle-new-password" class="fas fa-eye" style="position: absolute; top: 50%; right: 1.25rem; transform: translateY(-50%); cursor: pointer;"></i>
            </div>
            <div style="position: relative;">
                <input type="password" id="confirm-password" class="swal2-input pr-10" placeholder="Confirm New Password" style="padding-right: 2.5rem;" />
                <i id="toggle-confirm-password" class="fas fa-eye" style="position: absolute; top: 50%; right: 1.25rem; transform: translateY(-50%); cursor: pointer;"></i>
            </div>
            <div id="pw-hint" style="font-size: 12px; color: #6b7280; text-align: left; margin-top: -8px;">
                Must be 8+ characters and include uppercase, lowercase, and a number.
            </div>
            <div id="match-hint" style="font-size: 12px; text-align: left; margin-top: 4px;"></div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Change Password',
        cancelButtonText: 'Cancel',
        customClass: {
    confirmButton: 'bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded mr-2', // add margin-right
    cancelButton: 'bg-gray-300 hover:bg-gray-400 text-black px-4 py-2 rounded'
  },
        preConfirm: () => {
            const newPassword = Swal.getPopup().querySelector('#new-password').value;
            const confirmPassword = Swal.getPopup().querySelector('#confirm-password').value;

            const strongPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
            if (!newPassword) {
                Swal.showValidationMessage('Please enter a new password');
                return false;
            }
            if (!strongPattern.test(newPassword)) {
                Swal.showValidationMessage('Weak password. Use at least 8 chars with uppercase, lowercase, and a digit.');
                return false;
            }
            if (newPassword !== confirmPassword) {
                Swal.showValidationMessage('Passwords do not match');
                return false;
            }

            return { newPassword };
        },
        didOpen: () => {
            const toggleNewPassword = Swal.getPopup().querySelector('#toggle-new-password');
            const newPasswordInput = Swal.getPopup().querySelector('#new-password');
            const toggleConfirmPassword = Swal.getPopup().querySelector('#toggle-confirm-password');
            const confirmPasswordInput = Swal.getPopup().querySelector('#confirm-password');
            const matchHint = Swal.getPopup().querySelector('#match-hint');

            toggleNewPassword.addEventListener('click', () => {
                if (newPasswordInput.type === 'password') {
                    newPasswordInput.type = 'text';
                    toggleNewPassword.classList.remove('fa-eye');
                    toggleNewPassword.classList.add('fa-eye-slash');
                } else {
                    newPasswordInput.type = 'password';
                    toggleNewPassword.classList.remove('fa-eye-slash');
                    toggleNewPassword.classList.add('fa-eye');
                }
            });

            toggleConfirmPassword.addEventListener('click', () => {
                if (confirmPasswordInput.type === 'password') {
                    confirmPasswordInput.type = 'text';
                    toggleConfirmPassword.classList.remove('fa-eye');
                    toggleConfirmPassword.classList.add('fa-eye-slash');
                } else {
                    confirmPasswordInput.type = 'password';
                    toggleConfirmPassword.classList.remove('fa-eye-slash');
                    toggleConfirmPassword.classList.add('fa-eye');
                }
            });

            const updateMatchHint = () => {
                if (!confirmPasswordInput.value) { matchHint.textContent = ''; matchHint.style.color = '#6b7280'; return; }
                const same = newPasswordInput.value === confirmPasswordInput.value;
                matchHint.textContent = same ? 'Passwords match' : 'Passwords do not match';
                matchHint.style.color = same ? '#16a34a' : '#dc2626';
            };
            newPasswordInput.addEventListener('input', updateMatchHint);
            confirmPasswordInput.addEventListener('input', updateMatchHint);
        }
    }).then((changeResult) => {
        if (changeResult.isConfirmed) {
            fetch('change_password.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                credentials: 'include',
                body: `username=${encodeURIComponent(data.username)}&new_password=${encodeURIComponent(changeResult.value.newPassword)}`
            }).then(response => response.json())
              .then(updateData => {
                  if (updateData.status === 'success') {
                      Swal.fire({
                          title: 'Password changed successfully!',
                          icon: 'success',
                          timer: 2000,
                          showConfirmButton: false,
                      }).then(() => {
                          window.location.href = updateData.redirect_url;
                      });
                  } else {
                      Swal.fire('Error', 'Could not change password, please try again later.', 'error');
                  }
              })
              .catch(error => {
                  Swal.fire('Error', 'An error occurred while changing the password.', 'error');
              });
        }
    });
});

        } else {
            // Redirect based on user type
            if (data.user_type === 'student') {
                window.location.href = 'home.php';
            } else if (data.user_type === 'staff') {
                window.location.href = 'consultant.php';
            } else if (data.user_type === 'admin') {
                window.location.href = 'admin_dashboard.php';
            
            } else {
                window.location.href = 'home.php';
            }
        }
    } else {
        Swal.fire({
            title: 'Login Failed',
            text: data.message || 'Invalid credentials',
            icon: 'error',
            confirmButtonText: 'Try Again',
        });
    }
})

            .catch(error => {
                console.error('Login error:', error);
                Swal.fire({
                    title: 'Error',
                    text: 'An error occurred during login. Please try again later.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                });
            });
        }
    });
}

// Attach event listeners
document.getElementById('get-started-btn').addEventListener('click', showLoginPopup);
document.getElementById('login-btn').addEventListener('click', showLoginPopup);

// Optional: Check if user is already logged in
document.addEventListener('DOMContentLoaded', function() {
  // Add session check logic here if needed
});

function showForgotPasswordPopup() {
    Swal.fire({
        title: 'Password Reset Request',
        html: `
            <input type="text" id="fp-username" class="swal2-input" placeholder="Enter your username" />
            <input type="email" id="fp-email" class="swal2-input" placeholder="Enter your email" />
        `,
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: 'Submit',
        cancelButtonText: 'Cancel',
        customClass: {
            confirmButton: 'bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded mr-2',
            cancelButton: 'bg-gray-300 hover:bg-gray-400 text-black px-4 py-2 rounded'
        },
        preConfirm: () => {
            const username = Swal.getPopup().querySelector('#fp-username').value.trim();
            const email = Swal.getPopup().querySelector('#fp-email').value.trim();
            if (!username || !email) {
                Swal.showValidationMessage('Please enter both username and email');
                return false;
            }
            return { username, email };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('request_password_reset.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `username=${encodeURIComponent(result.value.username)}&email=${encodeURIComponent(result.value.email)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire('Request Sent!', data.message, 'success');
                } else {
                    Swal.fire('Error', data.message || 'Could not send request', 'error');
                }
            })
            .catch(error => {
                Swal.fire('Error', 'Something went wrong. Please try again later.', 'error');
            });
        }
    });
}

</script>

</body>
</html>
