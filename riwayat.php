<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan | LuvLaundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 min-h-screen p-8">
    <div class="max-w-6xl mx-auto">
        <div class="flex items-center gap-4 mb-8">
            <a href="index.html" class="p-2 hover:bg-slate-200 dark:hover:bg-slate-800 rounded-full transition">
                <i class="ph ph-arrow-left text-2xl"></i>
            </a>
            <h1 class="text-3xl font-bold">Riwayat Pesanan</h1>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 dark:bg-slate-900/50 text-[10px] uppercase tracking-widest font-bold text-slate-400">
                        <tr>
                            <th class="px-6 py-4">ID Pesanan</th>
                            <th class="px-6 py-4">Layanan</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                        <?php
                        $result = $conn->query("SELECT * FROM orders ORDER BY order_date DESC");
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                $s = strtoupper(trim($row['status']));
                                $status_label = $row['status'];
                                $status_class = 'bg-slate-100 dark:bg-slate-500/20 text-slate-700 dark:text-slate-400 border border-slate-300 dark:border-slate-500/30';

                                if (strpos($s, 'MENUNGGU') !== false) {
                                    $status_label = 'Menunggu Penjemputan';
                                    $status_class = 'bg-red-50 dark:bg-red-500/20 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-500/30';
                                } else if (strpos($s, 'JEMPUT') !== false) {
                                    $status_label = 'Dijemput';
                                    $status_class = 'bg-amber-50 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 border border-amber-200 dark:border-amber-500/30';
                                } else if (strpos($s, 'CEK') !== false || strpos($s, 'TIMBANG') !== false) {
                                    $status_label = 'Cek & Timbang';
                                    $status_class = 'bg-purple-50 dark:bg-purple-500/20 text-purple-600 dark:text-purple-400 border border-purple-200 dark:border-purple-500/30';
                                } else if (strpos($s, 'CUCI') !== false || strpos($s, 'PROSES') !== false) {
                                    $status_label = 'Proses Cuci';
                                    $status_class = 'bg-indigo-50 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-500/30';
                                } else if (strpos($s, 'SETRIKA') !== false || strpos($s, 'PACKING') !== false) {
                                    $status_label = 'Setrika/Packing';
                                    $status_class = 'bg-pink-50 dark:bg-pink-500/20 text-pink-600 dark:text-pink-400 border border-pink-200 dark:border-pink-500/30';
                                } else if (strpos($s, 'ANTAR') !== false) {
                                    $status_label = 'Siap Diantar';
                                    $status_class = 'bg-blue-50 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-500/30';
                                } else if (strpos($s, 'SELESAI') !== false) {
                                    $status_label = 'Selesai';
                                    $status_class = 'bg-green-50 dark:bg-green-500/20 text-green-600 dark:text-green-400 border border-green-200 dark:border-green-500/30';
                                }

                                echo "<tr class='hover:bg-slate-50 dark:hover:bg-slate-700/30 transition border-b border-slate-100 dark:border-slate-800'>
                                    <td class='px-6 py-4 font-bold text-sm text-blue-400'>#{$row['order_id']}</td>
                                    <td class='px-6 py-4 text-sm text-slate-700 dark:text-slate-200 font-semibold'>{$row['service_name']}</td>
                                    <td class='px-6 py-4 text-sm text-slate-500'>" . date('d M Y', strtotime($row['order_date'])) . "</td>
                                    <td class='px-6 py-4'><span class='px-2.5 py-1 md:px-3 md:py-1 {$status_class} text-[10px] md:text-xs font-bold rounded-full border uppercase whitespace-nowrap block text-center'>{$status_label}</span></td>
                                    <td class='px-6 py-4 font-bold text-sm text-indigo-500'>{$row['total_price']}</td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='px-6 py-8 text-center text-slate-500'>Belum ada riwayat pesanan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
