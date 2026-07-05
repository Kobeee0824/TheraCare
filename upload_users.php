<?php
session_start();
header('Content-Type: application/json');

// Include configuration
require_once 'config.php';
require_once 'src/Utils.php';

use TheraCare\Utils;

// Restrict to admin
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || ($_SESSION['user_type'] ?? '') !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
    exit();
}

// DB connection
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($conn->connect_errno) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $conn->connect_error]);
    exit();
}

// Require PhpSpreadsheet (Composer autoload)
if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
    echo json_encode(['success' => false, 'message' => 'Composer autoload not found. Run "composer install" in the project root.']);
    exit();
}
require __DIR__ . '/vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

// Platform checks
if (!extension_loaded('zip')) {
    echo json_encode(['success' => false, 'message' => 'PHP Zip extension (ext-zip) is not enabled. Enable it in php.ini and restart Apache.']);
    exit();
}
if (!extension_loaded('gd')) {
    echo json_encode(['success' => false, 'message' => 'PHP GD extension (ext-gd) is not enabled. Enable it in php.ini and restart Apache.']);
    exit();
}

if (!isset($_FILES['xlsx_file']) || $_FILES['xlsx_file']['error'] != 0) {
    echo json_encode(['success' => false, 'message' => 'No file uploaded or upload error.']);
    exit();
}

$fileTmpPath = $_FILES['xlsx_file']['tmp_name'];
// Basic validation for XLSX extension
$originalName = isset($_FILES['xlsx_file']['name']) ? $_FILES['xlsx_file']['name'] : '';
if (!preg_match('/\.xlsx$/i', $originalName)) {
    echo json_encode(['success' => false, 'message' => 'Invalid file type. Please upload a .xlsx file.']);
    exit();
}

try {
    $spreadsheet = IOFactory::load($fileTmpPath);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray();

    // Expected columns in XLSX: username, last_name, first_name, middle_name, email, grade_level, section, user_type, [optional: custom_password]
    $addedCount = 0;
    $updatedCount = 0;
    $generatedPasswords = []; // Store generated passwords for admin reference
    $skippedRows = []; // Track skipped rows with error messages
    $hasWarnings = false;
    
    for ($i = 1; $i < count($rows); $i++) { // skip header row
        $row = $rows[$i];
        $rowNumber = $i + 1; // Row number for error messages (1-indexed, accounting for header)

        // Get raw values before escaping for validation
        $username_raw = trim($row[0] ?? '');
        $last_name_raw = trim($row[1] ?? '');
        $first_name_raw = trim($row[2] ?? '');
        $middle_name_raw = trim($row[3] ?? '');
        $email_raw = trim($row[4] ?? '');
        $grade_level_raw = trim($row[5] ?? '');
        $section_raw = trim($row[6] ?? '');
        $user_type_raw = strtolower(trim($row[7] ?? ''));
        
        // Escape for database
        $username = $conn->real_escape_string($username_raw);
        $last_name = $conn->real_escape_string($last_name_raw);
        $first_name = $conn->real_escape_string($first_name_raw);
        $middle_name = $conn->real_escape_string($middle_name_raw);
        $email = $conn->real_escape_string($email_raw);
        $grade_level = $conn->real_escape_string($grade_level_raw);
        $section = $conn->real_escape_string($section_raw);
        $user_type = $conn->real_escape_string($user_type_raw);
        
        // Check if custom password is provided in column 8 (index 8)
        $customPassword = isset($row[8]) ? trim($row[8]) : null;

        // Validation based on role
        $validationErrors = [];
        $shouldSkip = false;

        // Validate user_type first
        if (empty($user_type_raw)) {
            $validationErrors[] = "Row $rowNumber: Missing Role";
            $shouldSkip = true;
        } elseif (!in_array($user_type_raw, ['student', 'staff', 'admin'])) {
            $validationErrors[] = "Row $rowNumber: Invalid Role '$user_type_raw' (must be student, staff, or admin)";
            $shouldSkip = true;
        }

        // Common required fields for all roles
        if (empty($username_raw)) {
            $validationErrors[] = "Row $rowNumber: Missing Username";
            $shouldSkip = true;
        }
        if (empty($first_name_raw)) {
            $validationErrors[] = "Row $rowNumber: Missing First Name";
            $shouldSkip = true;
        }
        if (empty($last_name_raw)) {
            $validationErrors[] = "Row $rowNumber: Missing Last Name";
            $shouldSkip = true;
        }
        if (empty($middle_name_raw)) {
            $validationErrors[] = "Row $rowNumber: Missing Middle Name";
            $shouldSkip = true;
        }
        if (empty($email_raw)) {
            $validationErrors[] = "Row $rowNumber: Missing Email";
            $shouldSkip = true;
        } elseif (!filter_var($email_raw, FILTER_VALIDATE_EMAIL)) {
            $validationErrors[] = "Row $rowNumber: Invalid Email Format";
            $shouldSkip = true;
        }

        // Role-specific validation
        if ($user_type_raw === 'student') {
            // For students: grade_level and section are REQUIRED
            if (empty($grade_level_raw)) {
                $validationErrors[] = "Row $rowNumber (Student): Missing Grade Level";
                $shouldSkip = true;
            }
            if (empty($section_raw)) {
                $validationErrors[] = "Row $rowNumber (Student): Missing Section";
                $shouldSkip = true;
            }
        } elseif (in_array($user_type_raw, ['staff', 'admin'])) {
            // For staff/admin: grade_level and section must be EMPTY
            if (!empty($grade_level_raw)) {
                $validationErrors[] = "Row $rowNumber ($user_type_raw): Grade Level must be empty for $user_type_raw role";
                $shouldSkip = true;
            }
            if (!empty($section_raw)) {
                $validationErrors[] = "Row $rowNumber ($user_type_raw): Section must be empty for $user_type_raw role";
                $shouldSkip = true;
            }
        }

        // If validation failed, skip this row
        if ($shouldSkip) {
            $hasWarnings = true;
            $skippedRows = array_merge($skippedRows, $validationErrors);
            continue;
        }

        // Set grade_level and section to empty string for staff/admin
        $grade_level_db = ($user_type_raw === 'student') ? $grade_level : '';
        $section_db = ($user_type_raw === 'student') ? $section : '';

        // Always use INSERT ... ON DUPLICATE KEY UPDATE for all cases
        // This prevents duplicate entry errors completely - MySQL handles it automatically
        // Check if user exists first to determine password generation, but always use INSERT ... ON DUPLICATE KEY UPDATE
        $check = $conn->query("SELECT id FROM users WHERE username='$username'");
        $userExists = ($check && $check->num_rows > 0);
        
        // Prepare password - only generate new password for new users
        // For existing users, password will be preserved (not updated in ON DUPLICATE KEY UPDATE)
        $hashedPassword = '';
        if (!$userExists) {
            // For new users, generate or use custom password
            if (!empty($customPassword)) {
                $password = $customPassword;
            } else {
                // Generate unique password that meets policy requirements
                $password = Utils::generateRandomPassword(12);
                
                // Store generated password for admin reference
                $generatedPasswords[] = [
                    'username' => $username,
                    'name' => $first_name . ' ' . $last_name,
                    'email' => $email,
                    'user_type' => $user_type,
                    'password' => $password
                ];
            }
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        } else {
            // For existing users, we need a placeholder password for INSERT syntax
            // But it won't be used since ON DUPLICATE KEY UPDATE doesn't update password
            // Get existing password to use as placeholder
            $existingUser = $conn->query("SELECT password FROM users WHERE username='$username'");
            if ($existingUser && $existingUser->num_rows > 0) {
                $existingRow = $existingUser->fetch_assoc();
                $hashedPassword = $existingRow['password']; // Use existing password as placeholder
            } else {
                // Fallback - generate a password (shouldn't happen)
                $hashedPassword = password_hash(Utils::generateRandomPassword(12), PASSWORD_DEFAULT);
            }
        }

        // Always use INSERT ... ON DUPLICATE KEY UPDATE - handles both insert and update automatically
        // Password is NOT updated in ON DUPLICATE KEY UPDATE, so existing passwords are preserved
        $insertQuery = "INSERT INTO users (username, last_name, first_name, middle_name, email, grade_level, section, user_type, password)
                      VALUES ('$username', '$last_name', '$first_name', '$middle_name', '$email', '$grade_level_db', '$section_db', '$user_type', '$hashedPassword')
                      ON DUPLICATE KEY UPDATE
                        last_name = VALUES(last_name),
                        first_name = VALUES(first_name),
                        middle_name = VALUES(middle_name),
                        email = VALUES(email),
                        grade_level = VALUES(grade_level),
                        section = VALUES(section),
                        user_type = VALUES(user_type)";
        
        $result = $conn->query($insertQuery);
        if ($result) {
            // Check if it was an insert or update by checking affected rows
            if ($conn->affected_rows == 1) {
                // New row inserted
                $addedCount++;
            } else {
                // Row updated (ON DUPLICATE KEY UPDATE returns 2 for updates, or 0 if no change)
                $updatedCount++;
            }
        } else {
            // If query fails, log the error
            $hasWarnings = true;
            $skippedRows[] = "Row $rowNumber: Failed to insert/update user '$username': " . $conn->error;
        }
    }

    $message = "Batch Upload: $addedCount users added, $updatedCount users updated.";
    if ($hasWarnings && count($skippedRows) > 0) {
        $message .= " " . count($skippedRows) . " row(s) skipped due to validation errors.";
    }

    echo json_encode([
        'success' => true, 
        'message' => $message,
        'generated_passwords' => $generatedPasswords,
        'password_count' => count($generatedPasswords),
        'has_warnings' => $hasWarnings,
        'skipped_rows' => $skippedRows
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error processing file: ' . $e->getMessage()]);
}

$conn->close();
?>