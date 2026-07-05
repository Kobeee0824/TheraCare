<footer id="contact" class="bg-blue-900 text-white py-10 px-6 relative z-10">
  <div class="max-w-6xl mx-auto px-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div>
        <h3 class="text-xl font-bold mb-4">About TheraCare</h3>
        <p class="mb-4 text-blue-100">We Provide compassionate mental health support and tools to help you on your wellness journey.</p>
         <!-- Social Media Icons (Arranged horizontally) -->
         <div class="flex justify-center mt-4">
    <a href="https://www.facebook.com" target="_blank" class="mx-4">
        <lord-icon   src="https://cdn.lordicon.com/lplofcfe.json"
    trigger="hover"
    stroke="bold"
    state="hover-roll"
    colors="primary:#ffffff,secondary:#ffffff" style="width:40px;height:40px;"></lord-icon>
    </a>
    <a href="https://www.twitter.com" target="_blank" class="mx-4">
        <lord-icon   src="https://cdn.lordicon.com/jvodbtcr.json"
    trigger="hover"
    stroke="bold"
    state="hover-draw"
    colors="primary:#ffffff,secondary:#ffffff" style="width:40px;height:40px;"></lord-icon>
    </a>
    <a href="https://www.instagram.com" target="_blank" class="mx-4">
        <lord-icon    src="https://cdn.lordicon.com/tgyvxauj.json"
    trigger="hover"
    stroke="bold"
    state="hover-rotate"
    colors="primary:#ffffff,secondary:#ffffff" style="width:40px;height:40px;"></lord-icon>
    </a>
</div>
      </div>
      
      <div class="md:ml-32"> <!-- Added margin to push Quick Links to the right -->
        <h3 class="text-lg font-bold mb-3">Quick Links</h3>
        <ul class="space-y-1 text-sm text-blue-100">
          <li><a href="<?php 
            if (isset($_SESSION['user_type'])) {
                switch($_SESSION['user_type']) {
                    case 'staff':
                        echo 'consultant.php';
                        break;
                    case 'admin':
                        echo 'admin_dashboard.php';
                        break;
                    case 'student':
                    default:
                        echo 'home.php';
                        break;
                }
            } else {
                echo 'home.php';
            }
          ?>" class="hover:text-blue-200">Home</a></li>
          <li><a href="#contact" class="hover:text-blue-200">About Us</a></li>
          <li><a href="#contact" class="hover:text-blue-200">Contact</a></li>
        </ul>
      </div>
      <div>
        <h3 class="text-lg font-bold mb-3">Contact</h3>
        <div class="space-y-1 text-sm text-blue-100">
          <!-- Phone Number with Lordicon -->
          <p class="flex items-center">
            <lord-icon
              src="https://cdn.lordicon.com/srsgifqc.json"
              trigger="hover"
              colors="primary:#ffffff"
              style="width:24px;height:24px; margin-right: 8px;">
            </lord-icon>
            (123) 456-7890
          </p>

          <!-- Email with Lordicon -->
          <p class="flex items-center">
            <lord-icon
            src="https://cdn.lordicon.com/vpbspaec.json"
            trigger="hover"
            stroke="bold"
            colors="primary:#ffffff,secondary:#ffffff"
              style="width:24px;height:24px; margin-right: 8px;">
            </lord-icon>
            support@theracare.com
          </p>
        </div>
      </div>
    </div>
    <div class="border-t border-blue-800 mt-6 pt-6 text-center text-blue-200 text-sm">
      <p>&copy; <?php echo date('Y'); ?> TheraCare. All rights reserved.</p>
    </div>
  </div>
</footer>
