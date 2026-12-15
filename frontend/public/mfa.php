<?php
session_start(); // Start session

require_once __DIR__ . '/../clients/backend_client.php'; // Loads sendToBackend()

$error = ''; // Error message; empty means no error

// Check if the user completed the first login step
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

//Generate OTP only if it hasnt been sent
if(empty($_SESSION['otp_sent'])) {
    $r = sendToBackend([
        'type'    => 'generate_mfa',
        'user_id' => $_SESSION['user_id']
    ]);

    if (!empty($r['success'])) {
        $_SESSION['otp_sent'] = true;
    } else {
        $error = 'Unable to send verification code.';
    }
}

// Runs when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Send user ID and verification code to the Backend
    $r = sendToBackend([
        'type' => 'verify_mfa',
        'user_id' => $_SESSION['user_id'],
        'otp' => $_POST['otp'] ?? '',
    ]);

    // Verification succeeded; remembers user and redirects to home.php
    if (!empty($r['success']) && !empty($r['session_key'])) {
        $_SESSION['user_id'] = $r['user_id'];
        $_SESSION['username'] = $r['username'];
        $_SESSION['session_key'] = $r['session_key'];

        unset($_SESSION['otp_sent']); 
        header('Location: home.php');
        exit;
    }

    // Verification failed; error message loaded
    $error = 'Invalid or expired verification code';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification | Forex Armitage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex justify-content-center align-items-center min-vh-100">

    <div class="card shadow-sm border-0 rounded-4 p-3 mx-3" style="width: 100%; max-width: 440px;">

        <div class="card-body">

            <h1 class="text-center fw-bold fs-3 mb-2">
                Verification
            </h1>

            <p class="text-center text-secondary fs-6 mb-4">
                Enter the six-digit verification code sent to your email.
            </p>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label for="otp" class="form-label fw-semibold mb-2">
                        Verification Code
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="otp"
                        name="otp"
                        placeholder="Enter your verification code"
                        maxlength="6"
                        pattern="[0-9]{6}"
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        required
                    >
                </div>

                <button
                    class="btn btn-primary w-100 py-2 fw-semibold mt-2"
                    type="submit"
                >
                    Verify
                </button>

            </form>

            <div class="text-center border-top mt-3 pt-3">

                <button
                    class="btn btn-outline-secondary w-100 py-2 fw-semibold"
                    onclick="location.href='./login.php'"
                    type="button"
                >
                    Back to Login
                </button>

            </div>

        </div>

    </div>

</body>
</html>