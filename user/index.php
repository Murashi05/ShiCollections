<?php
require_once '../config/database.php';

// Ambil data link yang aktif
$stmt = $pdo->query("SELECT * FROM links WHERE is_active = 1 ORDER BY id DESC");
$links = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShiCollections - Official Links</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; }
        
        /* Animasi halus untuk kartu */
        .link-card {
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        .link-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.15); /* Bayangan biru halus */
        }
        .link-card:active {
            transform: scale(0.98);
        }

        /* Animasi Masuk */
        .fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        @keyframes fadeInUp {
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">

    <div class="max-w-[480px] mx-auto min-h-screen bg-white shadow-2xl relative overflow-hidden flex flex-col">
        
        <div class="w-full h-44 bg-gradient-to-br from-blue-600 to-blue-700 rounded-b-[40px] absolute top-0 left-0 z-0 shadow-md"></div>

        <div class="relative z-10 px-6 pt-24 pb-10 flex-grow">
            
            <div class="flex flex-col items-center mb-10">
                
                <div class="w-28 h-28 p-1 bg-white rounded-full shadow-lg mb-4">
                    <div class="w-full h-full rounded-full bg-blue-50 overflow-hidden flex items-center justify-center border border-blue-100">
                        <img src="../assets/images/ShiCollection_Logo.png" 
                             alt="Logo" 
                             class="w-full h-full object-cover">
                    </div>
                </div>

                <div class="text-center fade-in-up" style="animation-delay: 0.1s;">
                    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">ShiCollections</h1>
                    <p class="text-blue-500 font-medium text-sm mt-1">Premium Picks for Everyone.</p>
                </div>
            </div>

            <div class="space-y-4 w-full">
                <?php 
                if (count($links) > 0):
                    $delay = 0.2;
                    foreach ($links as $link): 
                        $delay += 0.1; 
                ?>
                    <a href="<?= htmlspecialchars($link['url']) ?>" target="_blank" 
                       class="link-card fade-in-up flex items-center bg-white border border-slate-100 p-4 rounded-2xl shadow-sm group cursor-pointer"
                       style="animation-delay: <?= $delay ?>s;">
                        
                        <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center text-blue-600 text-xl group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300 flex-shrink-0">
                            <i class="<?= $link['icon'] ?>"></i>
                        </div>
                        
                        <div class="flex-1 px-4 text-center">
                            <span class="font-semibold text-slate-700 group-hover:text-blue-600 transition-colors text-sm sm:text-base">
                                <?= htmlspecialchars($link['title']) ?>
                            </span>
                        </div>

                        <div class="text-slate-300 group-hover:translate-x-1 transition-transform">
                            <i class="fa-solid fa-chevron-right text-xs"></i>
                        </div>
                    </a>

                <?php 
                    endforeach; 
                else:
                ?>
                    <div class="text-center py-12 px-6 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                        <i class="fa-regular fa-folder-open text-4xl text-slate-300 mb-3"></i>
                        <p class="text-slate-500 text-sm">Belum ada link yang ditambahkan.</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>

        <div class="py-8 text-center bg-white mt-auto">
            <div class="flex justify-center gap-6 mb-4">
                <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition">
                    <i class="fa-brands fa-instagram text-xl"></i>
                </a>
                <a href="https://www.tiktok.com/@piwcolections?is_from_webapp=1&sender_device=pc" class="w-10 h-10 flex items-center justify-center rounded-full text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition">
                    <i class="fa-brands fa-tiktok text-xl"></i>
                </a>
                <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition">
                    <i class="fa-regular fa-envelope text-xl"></i>
                </a>
            </div>
            
            <p class="text-xs text-slate-400 font-medium tracking-wide">
                &copy; <?= date('Y') ?> ShiCollections
            </p>
        </div>

    </div>

</body>
</html>