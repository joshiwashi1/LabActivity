<?php
session_start(); // session to store data

// Initialize the guestbook array if it's not set yet
if (!isset($_SESSION['guestbook'])) {
    $_SESSION['guestbook'] = array();
}

// Handle form submission via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if name and message are provided
    if (isset($_POST['name']) && isset($_POST['message'])) {
        $name = htmlspecialchars($_POST['name']);
        $message = htmlspecialchars($_POST['message']);

        // Save the message to the session array
        $_SESSION['guestbook'][] = array("name" => $name, "message" => $message);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guestbook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">
        <h2 class="text-center">Guestbook</h2>


        <!-- Guestbook Form (POST method) -->
        <form action="index.php" method="POST" class="mb-4">
            <div class="mb-3">
                <label for="name" class="form-label">Your Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Your Message</label>
                <textarea class="form-control" id="message" name="message" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit Message</button>
        </form>

        <!-- Display Messages -->
        <h4 class="mt-5">Messages</h4>
        <?php
        // Display messages based on GET parameter (filter by name)
        $filter = isset($_GET['user']) ? $_GET['user'] : '';

        if (count($_SESSION['guestbook']) > 0) {
            foreach ($_SESSION['guestbook'] as $entry) {
                if ($filter == '' || strtolower($entry['name']) == strtolower($filter)) {
                    echo "<div class='mb-4'>";
                    echo "<strong>" . $entry['name'] . ":</strong> " . $entry['message'];
                    echo " <a href='index.php?user=" . urlencode($entry['name']) . "' class='btn btn-sm btn-info'>View messages from " . $entry['name'] . "</a>";
                    echo "</div>";
                }
            }
            if($filter != ''){
                echo "<a href='index.php' class='btn btn-secondary mt-3'>Back to All Messages</a>";
            }
        } else {
            echo "<p>No messages yet!</p>";
        }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>