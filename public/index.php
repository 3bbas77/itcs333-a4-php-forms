<?php
declare(strict_types=1);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
/**
 * ITCS333 A4 starter — contact form.
 * Requirements (see README rubric):
 *   - GET: render the form
 *   - POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
 *   - invalid POST: re-render with inline errors + repopulated fields (200)
 *   - valid POST: redirect (302/303) to a success page (PRG)
 *   - escape all output with htmlspecialchars
 */

require_once __DIR__ . '/../src/validate.php';

$method = $_SERVER["REQUEST_METHOD"] ?? "GET";
$errors = [];
$name = "";
$email = "";
$message = "";
// TODO: implement the form handling here.
if($method === "POST"){
  $name = trim((string) ($_POST["name"] ?? ""));
    $email = trim((string) ($_POST["email"] ?? ""));
    $message = trim((string) ($_POST["message"] ?? ""));

   if (!validate_required($name)) {
        $errors["name"] = "the name is required";
    } else if (!validate_length($name, 2, 60)) {
        $errors["name"] = "the name needs to be between 2 and 60 characters";
    }

   if (!validate_required($email)) {
        $errors["email"] = "the email is required";
    } elseif (!validate_email($email)) {
        $errors["email"] = "the email is invalid";
    }
    if (!validate_required($message)) {
        $errors["message"] = "Message is required.";
    } elseif (!validate_length($message, 10, 1000)) {
        $errors["message"] = "Message must be 10 to 1000 characters.";
    }
    if (!$errors) {
        header("Location: success.php", true, 303);
        exit;
    }

}
//--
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
    <label>Name
      <input type="text" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">
    </label>
    <?php if (isset($errors["name"])): ?>
      <span><?php echo htmlspecialchars($errors["name"], ENT_QUOTES, 'UTF-8'); ?></span>
    <?php endif; ?><br>

    <label>Email
      <input type="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
    </label>
    <?php if (isset($errors["email"])): ?>
      <span><?php echo htmlspecialchars($errors["email"], ENT_QUOTES, 'UTF-8'); ?></span>
    <?php endif; ?><br>

    <label>Message
      <textarea name="message"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></textarea>
    </label>
    <?php if (isset($errors["message"])): ?>
      <span><?php echo htmlspecialchars($errors["message"], ENT_QUOTES, 'UTF-8'); ?></span>
    <?php endif; ?><br>

    <button type="submit">Send</button>
  </form>
</body>
</html>
