<?php
declare(strict_types=1);

error_reporting(E_ALL);

require_once __DIR__ . '/../src/validate.php';

$name = '';
$email = '';
$message = '';

$errors = [
    'name' => '',
    'email' => '',
    'message' => '',
];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Invalid name: must be between 2 and 60 characters.';
    }

    if (!validate_required($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email($email)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Invalid message: must be between 10 and 1000 characters.';
    }

    $hasErrors = $errors['name'] !== '' || $errors['email'] !== '' || $errors['message'] !== '';

    if (!$hasErrors) {
        header('Location: success.php', true, 303);
        exit;
    }

    http_response_code(200);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <form method="post" action="index.php">
    <div>
      <label>Name
        <input type="text" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">
      </label>
      <?php if ($errors['name'] !== ''): ?>
        <p><?php echo htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8'); ?></p>
      <?php endif; ?>
    </div>
    <br>

    <div>
      <label>Email
        <input type="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
      </label>
      <?php if ($errors['email'] !== ''): ?>
        <p><?php echo htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8'); ?></p>
      <?php endif; ?>
    </div>
    <br>

    <div>
      <label>Message
        <textarea name="message"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></textarea>
      </label>
      <?php if ($errors['message'] !== ''): ?>
        <p><?php echo htmlspecialchars($errors['message'], ENT_QUOTES, 'UTF-8'); ?></p>
      <?php endif; ?>
    </div>
    <br>

    <button type="submit">Send</button>
  </form>
</body>
</html>