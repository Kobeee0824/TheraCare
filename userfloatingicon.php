<?php
// userfloatingicon.php - Self-contained version

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in and get username safely
$username = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] && isset($_SESSION['username'])
    ? $_SESSION['username']
    : null;

// Only display if username exists
if ($username !== null): ?>
<div class="floating-username" id="floating-username-icon">
    <span class="username"><?php echo htmlspecialchars($username); ?></span>
</div>
<script>
(function() {
    // Fix iOS touch interaction for floating username icon
    var floatingIcon = document.getElementById('floating-username-icon');
    if (floatingIcon) {
        var touchStartTime = 0;
        var touchMoved = false;
        
        // Handle touch events for iOS
        floatingIcon.addEventListener('touchstart', function(e) {
            touchStartTime = Date.now();
            touchMoved = false;
            this.classList.add('active');
        }, { passive: true });
        
        floatingIcon.addEventListener('touchmove', function(e) {
            touchMoved = true;
        }, { passive: true });
        
        floatingIcon.addEventListener('touchend', function(e) {
            var touchDuration = Date.now() - touchStartTime;
            // Only prevent default if it was a quick tap (not a scroll)
            if (!touchMoved && touchDuration < 300) {
                e.preventDefault();
            }
            var self = this;
            // Keep active state briefly for visual feedback
            setTimeout(function() {
                self.classList.remove('active');
            }, 200);
        }, { passive: false });
        
        // Handle click events for compatibility (Android, desktop)
        floatingIcon.addEventListener('click', function(e) {
            this.classList.add('active');
            var self = this;
            setTimeout(function() {
                self.classList.remove('active');
            }, 200);
        });
        
        // Handle mouse events for desktop hover
        floatingIcon.addEventListener('mouseenter', function() {
            this.classList.add('active');
        });
        
        floatingIcon.addEventListener('mouseleave', function() {
            this.classList.remove('active');
        });
    }
})();
</script>
<?php endif; ?>
