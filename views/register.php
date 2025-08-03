<?php
require_once __DIR__ . '/components/toast.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = dbConnect();
    $name = $_POST['name'] ?? '';

    $first_name = explode(' ', $name)[0] ?? '';
    $last_name = explode(' ', $name)[1] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $result = createNewUser($db, $first_name, $last_name, $email, $password);

    if ($result['success']) {
        $userId = $result['data'];
        $stmt = $db->prepare("SELECT token FROM users WHERE user_id = :id");
        $stmt->execute(['id' => $userId]);
        $token = $stmt->fetchColumn();
        
        // Set token cookie (30 days)
        setcookie('auth_token', $token, time() + (86400 * 30), "/");

        header('Location: ?page=home');
        exit;
    }
}
?>

<div class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center">Create an Account</h2>
        <?php if (isset($result) && !$result['success']): ?>
            <?= createToast('error', 'Error', htmlspecialchars($result['message'])) ?>
        <?php endif; ?>

        <form method="POST" class="space-y-6">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" id="name" name="name" required
                    class="w-full px-4 py-2 shadow-sm rounded-md focus:outline-none bg-gray-100"
                    placeholder="Your full name" autocomplete="off" />
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email address</label>
                <input type="email" id="email" name="email" required
                    class="w-full px-4 py-2 shadow-sm rounded-md focus:outline-none bg-gray-100"
                    placeholder="you@example.com" autocomplete="off" />
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" id="password" name="password" required
                    class="w-full px-4 py-2 shadow-sm rounded-md focus:outline-none bg-gray-100"
                    placeholder="Enter your password" />
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition">
                Register
            </button>
        </form>

        <p class="mt-6 text-center text-gray-600">
            Already have an account?
            <a href="?page=login" class="text-blue-600 hover:underline">Log in here</a>
        </p>
    </div>
</div>