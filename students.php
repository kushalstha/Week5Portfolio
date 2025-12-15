<?php
include 'header.php';

echo "<h2>Students List</h2>";

if (!file_exists('students.txt') || filesize('students.txt') == 0) {
    echo "<p>No students found.</p>";
} else {
    $lines = file('students.txt', FILE_IGNORE_NEW_LINES);
    echo "<ul>";
    foreach ($lines as $line) {
        list($name, $email, $skills) = explode('|', $line);
        $skillsArray = explode(',', $skills);
        echo "<li><strong>$name</strong> ($email) - Skills: " . implode(', ', $skillsArray) . "</li>";
    }
    echo "</ul>";
}

include 'footer.php';
?>
