<?php
// Format the name: first letter uppercase, rest lowercase
function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

// Validate email format
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Convert skills string to array and clean extra spaces
function cleanSkills($string) {
    $skills = explode(',', $string);
    return array_map('trim', $skills);
}

// Save student info to students.txt
function saveStudent($name, $email, $skillsArray) {
    $line = $name . "|" . $email . "|" . implode(',', $skillsArray) . PHP_EOL;
    file_put_contents('students.txt', $line, FILE_APPEND);
}

// Upload portfolio file with validation
function uploadPortfolioFile($file) {
    $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
    $maxSize = 2 * 1024 * 1024; // 2MB

    if ($file['error'] != 0) {
        throw new Exception("File upload error.");
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        throw new Exception("Invalid file format. Only PDF, JPG, PNG allowed.");
    }

    if ($file['size'] > $maxSize) {
        throw new Exception("File exceeds maximum size of 2MB.");
    }

    $newName = uniqid() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $file['name']);
    $destination = "uploads/" . $newName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new Exception("Failed to move uploaded file.");
    }

    return $destination;
}
?>
