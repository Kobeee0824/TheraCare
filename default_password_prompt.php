<?php
// Check if user has default password and show prompt
if (isset($_SESSION['is_default_password']) && $_SESSION['is_default_password'] == 1): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show default password change prompt using SweetAlert2 (already loaded in the system)
    Swal.fire({
        title: 'Password Change Required',
        html: `
            <div class="text-left">
                <p class="mb-4">You are currently using a default password. For security reasons, please change it to a secure password.</p>
                <div class="bg-yellow-50 border border-yellow-200 rounded-md p-3 mb-4">
                    <p class="text-sm text-yellow-800">
                        <i class="fas fa-info-circle mr-1"></i>
                        This is a one-time requirement for your account security.
                    </p>
                </div>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Change Password Now',
        cancelButtonText: 'Skip for Now',
        confirmButtonColor: '#1e40af',
        cancelButtonColor: '#6b7280',
        allowOutsideClick: false,
        allowEscapeKey: false
    }).then((result) => {
        if (result.isConfirmed) {
            // Redirect to profile page where password change is available
            window.location.href = 'profile.php';
        } else {
            // User chose to skip - show a reminder
            Swal.fire({
                title: 'Reminder',
                text: 'You will be prompted to change your password on your next login.',
                icon: 'info',
                timer: 3000,
                showConfirmButton: false
            });
        }
    });
});
</script>
<?php endif; ?>
