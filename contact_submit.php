<?php
// contact_submit.php
include('dbconn.php'); // Include the database connection

// Basic anti-bot honeypot
$trap = $_POST['website'] ?? '';
if (!empty($trap)) {
    http_response_code(400);
    exit('Bad request.');
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

// Server-side validation
$errors = [];
if ($name === '' || mb_strlen($name) > 100)        $errors[] = 'Invalid name';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) $errors[] = 'Invalid email';
if ($subject === '' || mb_strlen($subject) > 150)  $errors[] = 'Invalid subject';
if ($message === '' || mb_strlen($message) > 5000) $errors[] = 'Invalid message';

if ($errors) {
    http_response_code(422);
    echo '<h2>Submission error</h2><p>'.implode('<br>', array_map('htmlspecialchars',$errors)).'</p>';
    echo '<p><a href="index.html#contact">Go back</a></p>';
    exit;
}

$ip = $_SERVER['REMOTE_ADDR'] ?? null;

// Save to DB
$stmt = $pdo->prepare("
    INSERT INTO contact_messages (name, email, subject, message, ip_address)
    VALUES (:name, :email, :subject, :message, :ip)
");

try {
    $stmt->execute([
        ':name'    => $name,
        ':email'   => $email,
        ':subject' => $subject,
        ':message' => $message,
        ':ip'      => $ip,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo "Database error: " . htmlspecialchars($e->getMessage());
    exit;
}

// Optionally: send yourself an email (uncomment & set your address)
// mail('you@example.com', "Portfolio contact: $subject", "From: $name <$email>\n\n$message");

// Render a minimal success page
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Message sent</title></head>
<body style="font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; padding: 24px;">
  <h2>✅ Thanks, your message was sent.</h2>
  <p>I’ll get back to you soon.</p>
  <p><a href="index.html#contact">Back to portfolio</a></p>
</body>
</html>
