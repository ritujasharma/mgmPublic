<?php
// Function to encrypt the password
function PasswordEncryption($Pwd, $key) {
    // Ensure the password is not empty
    if (empty($Pwd)) {
        return "Error: Password is empty";
    }
    
    // Encrypt using Rijndael 256 and CBC mode
    $encrypted = base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, md5($key), $Pwd, MCRYPT_MODE_CBC, md5(md5($key))));
    
    // Debugging: Show the encrypted base64 string
    echo "Encrypted (Base64): " . htmlspecialchars($encrypted) . "<br>";

    return $encrypted;
}

// Function to decrypt the password
function PasswordDecryption($EncrString, $key) {
    // Ensure the encrypted string is not empty
    if (empty($EncrString)) {
        return "Error: Encrypted string is empty";
    }

    // Decrypt using Rijndael 256 and CBC mode
    $decrypted = rtrim(mcrypt_decrypt(MCRYPT_RIJNDAEL_256, md5($key), base64_decode($EncrString), MCRYPT_MODE_CBC, md5(md5($key))), "\0");
    
    // Debugging: Show the decrypted result
    echo "Decrypted: " . htmlspecialchars($decrypted) . "<br>";

    return $decrypted;
}

// Default key
$key = "{smb22";

// Handle form submission
$action = "";
$result = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $inputPassword = $_POST['password'];
    $action = $_POST['action'];

    if ($action == 'Encrypt') {
        $result = PasswordEncryption($inputPassword, $key);
    } elseif ($action == 'Decrypt') {
        $result = PasswordDecryption($inputPassword, $key);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Encryption and Decryption</title>
</head>
<body>
    <h2>Password Encryption and Decryption</h2>

    <!-- Form for input -->
    <form method="POST" action="">
        <label for="password">Enter Password: </label>
        <input type="text" id="password" name="password" required>
        <br><br>

        <!-- Action buttons for encrypt or decrypt -->
        <input type="radio" id="encrypt" name="action" value="Encrypt" required>
        <label for="encrypt">Encrypt</label>

        <input type="radio" id="decrypt" name="action" value="Decrypt" required>
        <label for="decrypt">Decrypt</label>
        <br><br>

        <input type="submit" value="Submit">
    </form>

    <!-- Display result -->
    <?php if ($result != ""): ?>
        <h3>Result: </h3>
        <p><?php echo htmlspecialchars($result); ?></p>
    <?php endif; ?>
</body>
</html>
