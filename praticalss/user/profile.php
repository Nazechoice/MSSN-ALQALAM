<?php
require_once __DIR__ . '/bootstrap.php';

$user = $_SESSION['user'];
$success = '';
$error = '';

if (isset($_POST['update'])) {
    $name = trim($_POST['name'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '') {
        $error = 'Name cannot be empty.';
    } elseif ($password !== '' && strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $query = "UPDATE users SET name=?";
        $params = [$name];
        $types = "s";

        if ($password !== '') {
            $query .= ", password=?";
            $params[] = password_hash($password, PASSWORD_DEFAULT);
            $types .= "s";
        }

        $query .= " WHERE id=?";
        $params[] = $user['id'];
        $types .= "i";

        $stmt = $conn->prepare($query);
        $stmt->bind_param($types, ...$params);

        if ($stmt->execute()) {
            $success = 'Profile updated successfully.';
            $_SESSION['user']['name'] = $name;
            $user = $_SESSION['user'];
        } else {
            $error = 'We could not save your changes right now.';
        }
    }
}

user_page_start('Profile', 'profile', 'Update your account details and keep your login information current.');
?>
<section class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    <div class="grid gap-6 lg:grid-cols-[1fr,1.4fr]">
        <div class="rounded-2xl bg-slate-900 p-6 text-white">
            <p class="text-sm uppercase tracking-wide text-emerald-300">Account Summary</p>
            <h2 class="mt-3 text-2xl font-bold"><?= e($user['name']) ?></h2>
            <p class="mt-2 text-sm text-slate-300"><?= e($user['email']) ?></p>
            <div class="mt-6 rounded-xl bg-white/10 p-4 text-sm text-slate-200">
                Keep your profile name accurate and update your password whenever you need to secure your account.
            </div>
        </div>

        <div>
            <?php if ($success !== ''): ?>
                <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"><?= e($success) ?></div>
            <?php endif; ?>
            <?php if ($error !== ''): ?>
                <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="POST" class="space-y-5">
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Name</label>
                    <input type="text" name="name" value="<?= e($user['name']) ?>" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" value="<?= e($user['email']) ?>" disabled class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">New Password</label>
                    <input type="password" name="password" class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                    <p class="mt-2 text-sm text-slate-500">Leave blank if you want to keep your current password.</p>
                </div>
                <button name="update" class="rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">Save changes</button>
            </form>
        </div>
    </div>
</section>
<?php user_page_end(); ?>
