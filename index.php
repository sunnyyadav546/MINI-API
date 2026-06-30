<?php
$result_message = "";

// Agar form submit hua ho
if (isset($_POST['username']) && !empty($_POST['username'])) {
    // Input ko clean karein
    $user_input = htmlspecialchars($_POST['username']);
    
    // API ka full URL taiyar karein (Aap apne localhost port ke hisab se change kar sakte hain)
    $api_url = "http://localhost/mini-api/api/greet.php?name=" . urlencode($user_input);

    // Try-Catch block taaki crash na ho
    try {
        // API call karein
        $api_response = file_get_contents($api_url);
        
        if ($api_response === FALSE) {
            throw new Exception("API se data fetch nahi ho paya.");
        }

        // JSON ko decode karein associative array me
        $data = json_decode($api_response, true);
        $result_message = $data['message'];

    } catch (Exception $e) {
        $result_message = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mini API Project</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Rule: Apni registered email HTML comment me zaroor dalein -->
    <!-- Email: aapka-email@example.com -->

    <div class="container">
        <h2>Mini API Testing Frontend</h2>
        
        <!-- Form jahan se user input bhejega -->
        <form method="POST" action="">
            <label for="username">Apna Naam Likhein:</label>
            <input type="text" id="username" name="username" required>
            <button type="submit">API Call Karein</button>
        </form>

        <!-- Result Section -->
        <?php if (!empty($result_message)): ?>
            <div class="result-box">
                <h3>API Response:</h3>
                <p><?php echo htmlspecialchars($result_message); ?></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>