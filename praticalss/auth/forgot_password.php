<?php
require_once __DIR__ . '/../config/db.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$error = '';
$success = '';

if (isset($_POST['reset'])) {
    $email = trim($_POST['email'] ?? '');

    if ($email === '') {
        $error = 'Email is required.';
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 0) {
            $error = 'No account found with that email address.';
        } else {
            $newpass = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 8);
            $hash = password_hash($newpass, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE users SET password=? WHERE email=?");
            $update->bind_param("ss", $hash, $email);
            $update->execute();
            $success = 'Password reset complete. Demo password: ' . $newpass . '. Please change it after login.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password - MSSN Portal</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
<div class="flex min-h-screen items-center justify-center px-4 py-10">
    <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
        <div class="mb-6 text-center">
            <h1 class="text-3xl font-bold text-slate-900">Reset Password</h1>
            <p class="mt-2 text-sm text-slate-500">Enter your email address to generate a new demo password.</p>
        </div>
        <?php if ($success !== ''): ?><div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800"><?= e($success) ?></div><?php endif; ?>
        <?php if ($error !== ''): ?><div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-800"><?= e($error) ?></div><?php endif; ?>
        <form method="POST" class="space-y-4">
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                <input type="email" name="email" placeholder="you@example.com" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
            </div>
            <button name="reset" class="w-full rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">Reset password</button>
        </form>
        <a href="login.php" class="mt-5 inline-flex text-sm font-semibold text-emerald-700">Back to login</a>
    </div>
</div>
</body>
</html>
