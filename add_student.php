<?php
include 'header.php';
include 'functions.php';

$name = $email = $skills = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $name = formatName($_POST['name']);
        $email = $_POST['email'];
        $skills = $_POST['skills'];

        if (empty($name)) throw new Exception("Name is required.");
        if (!validateEmail($email)) throw new Exception("Invalid email.");
        if (empty($skills)) throw new Exception("Skills are required.");

        $skillsArray = cleanSkills($skills);
        saveStudent($name, $email, $skillsArray);

        echo "<p style='color:green;'>Student saved successfully!</p>";
        $name = $email = $skills = ""; // clear form

    } catch (Exception $e) {
        echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
    }
}
?>

<h2>Add Student Info</h2>
<form method="POST" action="">
    Name: <input type="text" name="name" value="<?= htmlspecialchars($name) ?>"><br><br>
    Email: <input type="text" name="email" value="<?= htmlspecialchars($email) ?>"><br><br>
    Skills (comma-separated): <input type="text" name="skills" value="<?= htmlspecialchars($skills) ?>"><br><br>
    <input type="submit" value="Save Student">
</form>

<?php
include 'footer.php';
?>
