<?php
function formatDate($date)
{
  return date('M j, Y', strtotime($date));
}

// Logout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
  $token = $_COOKIE['auth_token'] ?? null;
  if ($token) {
        $stmt = $db->prepare("SELECT user_id FROM users WHERE token = :token");
        $stmt->execute(['token' => $token]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            logoutUser($db, $user['user_id']);
        }
    }

    header('Location: ?page=login');
    exit;
}

$user = getAuthenticatedUser($db);

?>

<div class="w-full max-w-7xl mx-auto p-4">
  <div class="flex items-center justify-between mb-4">
    <div>
      <h1 class="text-xl lg:text-3xl md:text-2xl sm:text-xl font-bold">Welcome to
        <strong><?= htmlspecialchars(($user['first_name'] . " " . $user['last_name']) ?? 'Guest') ?></strong>
      </h1>
      <p class="mb-4 hidden md:block">Here you can manage your projects, tasks, and more in our Todo List Application.
      </p>
    </div>
    <div class="relative inline-block text-left" x-data="{ open: false }">
      <!-- Avatar Button -->
      <button @click="open = !open"
        class="inline-flex items-center justify-center w-10 h-10 bg-blue-600 text-white rounded-full uppercase font-bold focus:outline-none">
        <?php echo strtoupper($user["first_name"][0] . $user["last_name"][0]); ?>
      </button>

      <!-- Dropdown -->
      <div x-show="open" @click.away="open = false" x-transition
        class="absolute right-0 mt-2 min-w-48 bg-white border border-gray-200 rounded-lg shadow-lg z-50 p-2">

        <!-- User info -->
        <div class="px-4 py-2 text-sm text-gray-700 gap-y-1 border-b border-gray-200">
          <p class="font-semibold text-gray-700 text-xl">John Doe</p>
          <p class="text-gray-500"><?= htmlspecialchars(($user['email']) ?? 'guest@gmail.com') ?></p>
          <p class="text-gray-500 text-sm">Joined: <?= formatDate($user['created_at']) ?></p>
        </div>
        <div class="py-2">
          <a href="?page=settings"
            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md flex items-center gap-x-2">
            <span class="material-symbols-outlined text-sm">settings</span> Settings
          </a>
          <form method="POST">
            <button type="submit" name="logout"
              class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100 rounded-md flex items-center gap-x-2">
              <span class="material-symbols-outlined">logout</span>
              Sign Out
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <div class="bg-white shadow rounded-lg p-2 md:p-6">
    <div class="flex items-center justify-between">
      <h2 class="text-xl md:text-2xl font-semibold">Your Projects</h2>
      <a href="?page=project"
        class="px-2 md:px-4 py-2 bg-blue-600 text-white rounded-full md:rounded-lg hover:bg-blue-700 flex items-center items-center gap-x-2">
        <span class="material-symbols-outlined">add</span> <span class="hidden md:block">New Project</span>
      </a>
    </div>
    <p class="text-gray-600 mb-4">Here you can manage your projects.</p>
    <div class="grid grid-cols-1 lg:grid-cols-3 md:grid-cols-2 gap-2">
      <div class="bg-gray-100 p-4 rounded-lg">
        <div class="flex items-center justify-between">
          <h3 class="text-lg font-semibold mb-1">Project 1</h3>
          <div class="relative inline-block text-left" x-data="{ projectMenu: false }">
            <button @click="projectMenu  = !projectMenu "
              class="inline-flex items-center justify-center w-10 h-10 bg-gray-100 hover:bg-gray-200 rounded-full focus:outline-none">
              <span class="material-symbols-outlined">
                more_horiz
              </span>
            </button>
            <!-- Dropdown -->
            <div x-show="projectMenu" @click.away="projectMenu = false" x-transition
              class="absolute right-0 mt-2 min-w-48 bg-white border border-gray-200 rounded-lg shadow-lg z-50 p-1">
              <div class="py-1">
                <a href="?page=list"
                  class="w-full text-left px-4 py-2 text-sm text-blue-600 hover:bg-gray-100 rounded-md flex items-center gap-x-2">
                  <span class="material-symbols-outlined text-sm">page_info</span> Go to Project
                </a>
                <button type="button"
                  class="w-full text-left px-4 py-2 text-sm text-green-600 hover:bg-gray-100 rounded-md flex items-center gap-x-2">
                  <span class="material-symbols-outlined text-sm">edit_note</span> Modify Project
                </button>
                <button type="button"
                  class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100 rounded-md flex items-center gap-x-2">
                  <span class="material-symbols-outlined">
                    delete_sweep
                  </span>Delete Project
                </button>
              </div>
            </div>
          </div>
        </div>
        <p class="text-gray-600">Description of task 1.</p>
        <small class="text-gray-500">Last updated: 2023-01-01</small>
      </div>
      <div class="bg-gray-100 p-4 rounded-lg">
        <h3 class="text-lg font-semibold mb-1">Task 2</h3>
        <p class="text-gray-600">Description of task 2.</p>
        <small class="text-gray-500">Last updated: 2023-01-01</small>
      </div>
      <div class="bg-gray-100 p-4 rounded-lg">
        <h3 class="text-lg font-semibold mb-1">Task 3</h3>
        <p class="text-gray-600">Description of task 3.</p>
        <small class="text-gray-500">Last updated: 2023-01-01</small>
      </div>
    </div>
  </div>
</div>