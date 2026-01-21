<?php
session_start();
require_once '../config/database.php';
if (!isset($_SESSION['admin_logged_in'])) header("Location: login.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO links (title, url, icon, is_active) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST['title'], $_POST['url'], $_POST['icon'], isset($_POST['is_active']) ? 1 : 0]);
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Link</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-slate-50 min-h-screen p-4 flex items-center justify-center">

    <div class="bg-white w-full max-w-lg p-6 md:p-8 rounded-xl shadow-md border border-slate-200">
        <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-plus-circle text-blue-600"></i> Tambah Link Baru
        </h2>
        
        <form method="POST">
            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Judul Link</label>
                <input type="text" name="title" class="w-full border border-slate-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition" placeholder="Contoh: WhatsApp Admin" required>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-2">URL Tujuan</label>
                <input type="url" name="url" class="w-full border border-slate-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition" placeholder="https://..." required>
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Icon Class (FontAwesome)</label>
                <div class="flex gap-2">
                    <input type="text" name="icon" class="w-full border border-slate-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition" placeholder="fa-brands fa-whatsapp" required>
                    <a href="https://fontawesome.com/search?m=free" target="_blank" class="bg-slate-100 border border-slate-300 text-slate-600 px-4 rounded-lg flex items-center hover:bg-slate-200 text-sm">Cari</a>
                </div>
            </div>
            
            <div class="mb-8 flex items-center p-3 bg-blue-50 rounded-lg border border-blue-100">
                <input type="checkbox" name="is_active" id="active" class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500 border-gray-300" checked>
                <label for="active" class="ml-3 text-slate-700 font-medium cursor-pointer">Tampilkan Link ke Publik?</label>
            </div>
            
            <div class="flex gap-3">
                <a href="dashboard.php" class="w-1/3 text-center py-3 border border-slate-300 rounded-lg text-slate-600 font-medium hover:bg-slate-50 transition">Batal</a>
                <button type="submit" class="w-2/3 bg-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-700 shadow-md transition">Simpan Link</button>
            </div>
        </form>
    </div>

</body>
</html>