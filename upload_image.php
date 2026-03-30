<?php
if (isset($_POST['upload_image'])) {
    $category_name = $_POST['category_name']; // Retrieve category name
    $upload_dir = "image/"; // Path to the directory where images will be uploaded

    // Check if the image file is uploaded
    if (isset($_FILES['category_image']) && $_FILES['category_image']['error'] == 0) {
        $file_name = $_FILES['category_image']['name'];
        $file_tmp = $_FILES['category_image']['tmp_name'];
        $file_size = $_FILES['category_image']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

        // Check if file type is allowed
        if (in_array($file_ext, $allowed_ext)) {
            // Generate a new name for the image (to avoid file name conflicts)
            $new_file_name = uniqid('', true) . '.' . $file_ext;

            // Move the uploaded image to the desired folder
            if (move_uploaded_file($file_tmp, $upload_dir . $new_file_name)) {
                include 'config.php';

                // Prepare SQL query
                $query = "INSERT INTO categories (category_name, image) VALUES (?, ?)";

                // Prepare statement
                $stmt = $db->prepare($query);
                if ($stmt === false) {
                    die("Error preparing the SQL query: " . $db->error);
                }

                // Bind parameters and execute the query
                $stmt->bind_param("ss", $category_name, $new_file_name);
                if ($stmt->execute()) {
                    echo "Category image uploaded successfully!";
                } else {
                    echo "Error executing query: " . $stmt->error;
                }

                // Close the prepared statement
                $stmt->close();
            } else {
                echo "Error uploading image.";
            }
        } else {
            echo "Invalid file type. Only JPG, JPEG, PNG, and GIF files are allowed.";
        }
    } else {
        echo "Error: No file uploaded.";
    }
}
?>

<form action="upload_image.php" method="POST" enctype="multipart/form-data">
    <label for="category_image">Upload Category Image:</label>
    <input type="file" name="category_image" id="category_image" accept="image/*" required>
    <input type="text" name="category_name" placeholder="Category Name" required>
    <button type="submit" name="upload_image">Upload Image</button>
</form>