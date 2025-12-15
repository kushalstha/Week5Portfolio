<?php
include 'header.php';
include 'functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $uploadedFile = uploadPortfolioFile($_FILES['portfolio']);
        echo "<p style='color:green;'>File uploaded successfully: $uploadedFile</p>";
    } catch (Exception $e) {
        echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
    }
}
?>

<h2>Upload Portfolio File</h2>
<form method="POST" enctype="multipart/form-data">
    Select File: <input type="file" name="portfolio"><br><br>
    <input type="submit" value="Upload">
</form>

<?php
include 'footer.php';
?>
