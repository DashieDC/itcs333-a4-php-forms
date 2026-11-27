<?php
declare(strict_types=1);

//contact form page
error_reporting(E_ALL); // show all errors

require_once __DIR__ . '/../src/validate.php';

// short function to escape output 
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// gets a value from $_POST safely, returns empty string if missing
function post_value(string $key): string
{
    if (isset($_POST[$key]) && is_string($_POST[$key])) {
        return trim($_POST[$key]);
    }
    return '';
}

$name = '';
$email = '';
$message = '';
$errors = [];

// only run the checks when the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = post_value('name');
    $email = post_value('email');
    $message = post_value('message');

    // check name
    if (!validate_required($name)) {
        $errors['name'] = 'Name is required :(';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Name must be between 2 and 60 characters.';
    }

    // check email
    if (!validate_required($email)) {
        $errors['email'] = 'Email is required :(';
    } elseif (!validate_email($email)) {
        $errors['email'] = 'Please enter a valid email.';
    }

    // check message
    if (!validate_required($message)) {
        $errors['message'] = 'Message is required :(';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }

    // no errors = redirect (Post/Redirect/Get)
    // this stops the form from being sent again when the page is refreshed
    if (empty($errors)) {
        header('Location: index.php?success=1', true, 303);
        exit;
    }
    // if there are errors we just continue and show the form again 
}

// success page state (after the redirect)
$success = isset($_GET['success']) && $_GET['success'] === '1';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Us</title>
    <style>
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <h1>Contact Us</h1>

    <?php if ($success): ?>
        <p class="success">Thank you! Your message was sent successfully :D </p>
        <p><a href="index.php">Send another message</a></p>
    <?php else: ?>
        <form method="post" action="index.php" novalidate>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?= e($name) ?>">
            <?php if (isset($errors['name'])): ?>
                <div class="error"><?= e($errors['name']) ?></div>
            <?php endif; ?>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>">
            <?php if (isset($errors['email'])): ?>
                <div class="error"><?= e($errors['email']) ?></div>
            <?php endif; ?>

            <label for="message">Message</label>
            <textarea id="message" name="message" rows="6"><?= e($message) ?></textarea>
            <?php if (isset($errors['message'])): ?>
                <div class="error"><?= e($errors['message']) ?></div>
            <?php endif; ?>

            <button type="submit">Send</button>
        </form>
    <?php endif; ?>
</body>
</html>
