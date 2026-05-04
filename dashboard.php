<?php
session_start();

// Security Check: Only admins allowed
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    $_SESSION['error'] = "Access Denied: Admin privileges required.";
    header("Location: home.php");
    exit();
}

require_once 'inquiry_read.php';
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FIASS</title>
    <script src="assets/3.4.17"></script>
    <link rel="icon" href="assets/logo.png" type="image/png">
    <link href="assets/flowbite.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/whatsapp.css">
</head>

<body class="bg-gray-50">
    <?php include 'header.php'; ?>

    <main class="container mx-auto px-4 py-12 max-w-screen-xl">
        <!-- Dashboard Header with Flex for Title and Messages -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4" id="status-message">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 font-heading">Admin Dashboard</h1>
                <p class="text-gray-600 font-body">Manage farmer inquiries and system data.</p>
            </div>

            <!-- Session Messages -->
            <div class="flex-1 max-w-md md:text-right">
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="inline-block bg-green-100 border border-green-200 text-green-700 px-6 py-3 rounded-xl text-sm font-medium animate-fade-in shadow-sm">
                        <span class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <?= $_SESSION['success']; ?>
                        </span>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php elseif (isset($_SESSION['error'])): ?>
                    <div class="inline-block bg-red-100 border border-red-200 text-red-700 px-6 py-3 rounded-xl text-sm font-medium animate-fade-in shadow-sm">
                        <span class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            <?= $_SESSION['error']; ?>
                        </span>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
            <div class="p-6 border-b border-gray-200 bg-gray-50/50">
                <h2 class="text-xl font-semibold text-gray-800">Inquiry List</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Full Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (empty($inquiries)): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500 font-body italic">
                                    No inquiries found in the database.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($inquiries as $inquiry): ?>
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-medium"><?= htmlspecialchars($inquiry['fullname']) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?= htmlspecialchars($inquiry['email']) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-semibold"><?= htmlspecialchars($inquiry['subject']) ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate" title="<?= htmlspecialchars($inquiry['message']) ?>">
                                        <?= htmlspecialchars($inquiry['message']) ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <form action="inquiry_delete.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this inquiry?');">
                                            <input type="hidden" name="id" value="<?= $inquiry['id'] ?? $inquiry['ID']; ?>">
                                            <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1 rounded-md transition-colors duration-200">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="assets/flowbite.min.js"></script>
</body>

</html>