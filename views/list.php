<div class="w-full max-w-7xl mx-auto p-4">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-x-2">
            <a href="?page=home"
                class="text-sm text-gray-600 px-2 md:px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg flex items-center gap-x-1"><span
                    class="material-symbols-outlined text-sm">
                    arrow_back
                </span>Back</a>
            <h1 class="text-xl lg:text-3xl md:text-2xl sm:text-xl font-bold text-gray-800 line-clamp-1">JavaScript - Task
                Management
                System
            </h1>
        </div>
        <button type="button"
            class="px-2 md:px-4 py-2 text-sm text-green-600 bg-gray-100 hover:bg-gray-200 rounded-full md:rounded-lg flex items-center gap-x-2">
            <span class="material-symbols-outlined text-sm">add_circle</span> <span class="hidden md:block">New
                Task</span>
        </button>
    </div>

    <!-- Task List -->
    <div class="bg-white border-t border-gray-200 mt-4 mb-2 py-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl md:text-2xl font-semibold">Tasks</h2>
            <div class="flex items-center gap-x-2">
                <button type="button"
                    class="px-2 md:px-4 py-2 text-sm text-green-600 bg-gray-100 hover:bg-gray-200 rounded-full md:rounded-lg flex items-center gap-x-2">
                    <span class="material-symbols-outlined text-sm">filter_list</span> <span
                        class="hidden md:block">Filter</span>
                </button>
                <button type="button"
                    class="px-2 md:px-4 py-2 text-sm text-green-600 bg-gray-100 hover:bg-gray-200 rounded-full md:rounded-lg flex items-center gap-x-2">
                    <span class="material-symbols-outlined text-sm">sort</span> <span
                        class="hidden md:block">Sort</span>
                </button>
            </div>
        </div>
        <p class="text-gray-600 mb-4">Here you can manage by adding new task, update, delete, and filter the tasks.</p>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left text-gray-700 bg-white border border-gray-200 rounded-lg">
                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">No.</th>
                        <th class="px-4 py-3">Task Name</th>
                        <th class="px-4 py-3">Description</th>
                        <th class="px-4 py-3">Due Date</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr>
                        <td class="px-4 py-3">1</td>
                        <td class="px-4 py-3 font-medium">Design Homepage</td>
                        <td class="px-4 py-3">Create UI layout for homepage</td>
                        <td class="px-4 py-3">2025-08-10</td>
                        <td class="px-4 py-3">
                            <span
                                class="inline-block px-2 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full">In
                                Progress</span>
                        </td>
                        <td class="px-4 py-3 flex items-center justify-center gap-x-2">
                            <button
                                class="text-sm text-blue-600 px-2 py-1 bg-blue-100 hover:bg-blue-200 rounded-lg flex items-center gap-x-1"><span
                                    class="material-symbols-outlined text-sm">
                                    checkbook</span>Modify</button>
                            <button
                                class="text-sm text-red-600 px-2 py-1 bg-red-100 hover:bg-red-200 rounded-lg flex items-center gap-x-1"><span
                                    class="material-symbols-outlined text-sm">
                                    delete_sweep
                                </span>Delete</button>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3">2</td>
                        <td class="px-4 py-3 font-medium">Fix Bug #234</td>
                        <td class="px-4 py-3">Resolve login redirect issue</td>
                        <td class="px-4 py-3">2025-08-12</td>
                        <td class="px-4 py-3">
                            <span
                                class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Done</span>
                        </td>
                        <td class="px-4 py-3 flex items-center justify-center gap-x-2">
                            <button
                                class="text-sm text-blue-600 px-2 py-1 bg-blue-100 hover:bg-blue-200 rounded-lg flex items-center gap-x-1"><span
                                    class="material-symbols-outlined text-sm">
                                    checkbook</span>Modify</button>
                            <button
                                class="text-sm text-red-600 px-2 py-1 bg-red-100 hover:bg-red-200 rounded-lg flex items-center gap-x-1"><span
                                    class="material-symbols-outlined text-sm">
                                    delete_sweep
                                </span>Delete</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</div>