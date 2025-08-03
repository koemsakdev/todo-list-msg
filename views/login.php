<?php
require_once __DIR__ . '/components/toast.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = dbConnect();

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $result = loginUser($db, $email, $password);

    if ($result['success']) {
        setcookie('auth_token',  $result['token'], time() + (30 * 24 * 60 * 60), '/');
        header('Location: ?page=home');
    }
}
?>

<div class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center">Login to Your Account</h2>
        <?php if (isset($result) && !$result['success']): ?>
            <?= createToast('error', 'Error', htmlspecialchars($result['message'])) ?>
        <?php endif; ?>

        <form action="?page=login" method="POST" class="space-y-6">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email address</label>
                <input type="email" id="email" name="email" required
                    class="w-full px-4 py-2 shadow-sm rounded-md focus:outline-none bg-gray-100"
                    placeholder="Enter your email" autocomplete="off" />
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" id="password" name="password" required
                    class="w-full px-4 py-2 shadow-sm rounded-md focus:outline-none bg-gray-100"
                    placeholder="Enter your password" />
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition">
                Log In
            </button>
        </form>
        <p class="mt-6 text-center text-gray-600">
            Don’t have an account?
            <a href="?page=register" class="text-blue-600 hover:underline">Register here</a>
        </p>
    </div>
</div>