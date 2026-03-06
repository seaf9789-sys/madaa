<?php
// DB config
$host = 'localhost';
$db   = 'madaa';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);
If ($conn->connect_error) {
    Die('DB connection failed: ' . $conn->connect_error);
}

// Helper functions
Function get_device_id() {
    // Windows
    If (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        $computer = getenv('COMPUTERNAME'); // اسم الجهاز
        $user     = getenv('USERNAME');     // اسم المستخدم
        $disk     = substr(str_replace(':','',getcwd()),0,1); // الحرف الرئيسي للـ drive
        Return hash('sha256', $computer.$user.$disk);
    }
    Return 'UNSUPPORTED_OS';
}

Function generate_license_key($device_id) {
    Return hash('sha256', $device_id . 'DARK_ZERO_SECRET_2026');
}

// Process form
$error = '';
If ($_POST) {
    $device = get_device_id();
    $key    = trim($_POST['license_key']);

    If ($key === generate_license_key($device)) {
        // Clear old license
        $conn->query("TRUNCATE TABLE system_license");
        // Insert new
        $stmt = $conn->prepare("INSERT INTO system_license (device_id, license_key, activated_at, expires_at) VALUES (?, ?, ?, ?)");
        $now  = date('Y-m-d H:i:s');
        $exp  = date('Y-m-d H:i:s', strtotime('+10 days'));
        $stmt->bind_param('ssss', $device, $key, $now, $exp);
        $stmt->execute();
        Echo "<p style='color:green;'>System activated successfully! You can now login.</p>";
    } else {
        $error = 'Invalid license key';
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>System Activation</title></head>
<body>
<h2>Activate System</h2>
<?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>
<?php 

?>
<br>
<?php echo generate_license_key(get_device_id()); ?>
<br>
<form method="post">
    <input type="text" name="license_key" placeholder="Activation Code" required>
    <button type="submit">Activate</button>
</form>
</body>
</html>

