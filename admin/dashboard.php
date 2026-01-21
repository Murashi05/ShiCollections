<?php
session_start();
require_once '../config/database.php';

// Cek Login
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

// Logika Hapus
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM links WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: dashboard.php");
}

// Ambil Data Link
$stmt = $pdo->query("SELECT * FROM links ORDER BY created_at DESC");
$links = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen font-sans text-slate-800">
    
    <nav class="bg-white shadow-sm border-b border-slate-200 px-4 py-4 flex justify-between items-center sticky top-0 z-50">
        <h1 class="font-bold text-lg md:text-xl text-blue-900">Admin Panel</h1>
        <a href="logout.php" class="text-sm font-medium text-slate-500 hover:text-red-600 transition">Keluar</a>
    </nav>

    <div class="max-w-5xl mx-auto p-4 md:p-8">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Daftar Link</h2>
                <p class="text-slate-500 text-sm">Kelola semua link yang tampil di halaman publik.</p>
            </div>
            
            <a href="add_link.php" class="w-full md:w-auto text-center bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700 shadow-sm hover:shadow transition flex items-center justify-center gap-2 font-medium">
                <i class="fa-solid fa-plus"></i> Tambah Link Baru
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[700px]"> 
                    
                    <thead class="bg-slate-100 text-slate-700 border-b border-slate-200">
                        <tr>
                            <th class="p-5 text-sm font-semibold uppercase tracking-wider">Link Info</th>
                            <th class="p-5 text-center text-sm font-semibold uppercase tracking-wider w-32">Status</th>
                            <th class="p-5 text-center text-sm font-semibold uppercase tracking-wider w-36">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if (count($links) > 0): ?>
                            <?php foreach ($links as $link): ?>
                            <tr class="hover:bg-slate-50 transition duration-150 ease-in-out">
                                <td class="p-5">
                                    <div class="flex items-start gap-4">
                                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex-shrink-0 flex items-center justify-center text-blue-600 text-xl">
                                            <i class="<?= $link['icon'] ?>"></i>
                                        </div>
                                        <div class="min-w-0 pt-1">
                                            <div class="font-semibold text-slate-900 text-base mb-1"><?= htmlspecialchars($link['title']) ?></div>
                                            <div class="text-sm text-slate-500 truncate max-w-[250px] md:max-w-md font-mono bg-slate-100 px-2 py-0.5 rounded inline-block">
                                                <?= htmlspecialchars($link['url']) ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-5 text-center align-middle">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium border <?= $link['is_active'] ? 'bg-green-50 text-green-700 border-green-200' : 'bg-red-50 text-red-700 border-red-200' ?>">
                                        <?php if($link['is_active']): ?>
                                            <span class="w-2 h-2 me-2 bg-green-500 rounded-full"></span> Aktif
                                        <?php else: ?>
                                            <span class="w-2 h-2 me-2 bg-red-500 rounded-full"></span> Nonaktif
                                        <?php endif; ?>
                                    </span>
                                </td>
                                <td class="p-5 text-center align-middle">
                                    <div class="flex justify-center items-center gap-3">
                                        <a href="edit_link.php?id=<?= $link['id'] ?>" class="text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition" title="Edit">
                                            <i class="fa-solid fa-pen-to-square text-lg"></i>
                                        </a>
                                        <a href="dashboard.php?delete=<?= $link['id'] ?>" onclick="return confirm('Hapus permanen link ini?')" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition" title="Hapus">
                                            <i class="fa-regular fa-trash-can text-lg"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="p-12 text-center text-slate-400 flex flex-col items-center justify-center gap-4">
                                    <i class="fa-solid fa-folder-open text-4xl text-slate-300"></i>
                                    <p>Belum ada data link tersedia.</p>
                                    <a href="add_link.php" class="text-blue-600 font-medium hover:underline">Tambah Link Sekarang</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div> </div>
        
        <div class="mt-8 text-center pb-8">
            <a href="../user/index.php" target="_blank" class="inline-flex items-center gap-2 text-blue-600 font-semibold hover:text-blue-800 transition bg-white px-6 py-3 rounded-full shadow-sm border border-blue-100 hover:shadow-md">
                <span>Lihat Halaman Publik</span> <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
        </div>
    </div>
</body>
</html>