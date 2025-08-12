<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate input
    $fullName = sanitizeInput($_POST['fullName']);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $phone = sanitizeInput($_POST['phone']);
    $experience = sanitizeInput($_POST['experience']);
    $position = sanitizeInput($_POST['position']);
    $portfolio = filter_var($_POST['portfolio'], FILTER_VALIDATE_URL) ?: null;
    $coverLetter = sanitizeInput($_POST['coverLetter']);
    
    // Validation
    $errors = [];
    
    if (empty($fullName)) $errors[] = "Full name is required";
    if (!$email) $errors[] = "Valid email is required";
    if (empty($phone)) $errors[] = "Phone number is required";
    if (empty($experience)) $errors[] = "Experience level is required";
    if (empty($position)) $errors[] = "Position is required";
    
    // Handle file upload
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] == 0) {
        $allowed_types = ['pdf', 'doc', 'docx'];
        $file_extension = strtolower(pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION));
        $max_file_size = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($file_extension, $allowed_types)) {
            $errors[] = "Only PDF, DOC, and DOCX files are allowed";
        }
        
        if ($_FILES['resume']['size'] > $max_file_size) {
            $errors[] = "File size must be less than 5MB";
        }
        
        // Create uploads directory if it doesn't exist
        $upload_dir = 'uploads/resumes/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        if (empty($errors)) {
            $resume_filename = generateRandomFileName($_FILES['resume']['name']);
            $resume_path = $upload_dir . $resume_filename;
            
            if (!move_uploaded_file($_FILES['resume']['tmp_name'], $resume_path)) {
                $errors[] = "Failed to upload resume";
            }
        }
    } else {
        $errors[] = "Resume is required";
    }
    
    // If no errors, save to database
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO job_applications (full_name, email, phone, experience, position, portfolio, cover_letter, resume_filename, resume_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssss", $fullName, $email, $phone, $experience, $position, $portfolio, $coverLetter, $resume_filename, $resume_path);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Application submitted successfully! We will review your application and contact you soon.";
        } else {
            $_SESSION['error_message'] = "Error submitting application. Please try again.";
        }
        
        $stmt->close();
    } else {
        $_SESSION['error_message'] = implode(', ', $errors);
    }
}

header('Location: index.php#application');
exit();
?>
