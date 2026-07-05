<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'TheraCare' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        .chart-container { height: 300px; }
        .mood-option:hover { transform: scale(1.1); }
        .mood-option.selected { transform: scale(1.15); box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.5); }
        #moodDetailModal { transition: all 0.3s ease; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.3s ease; }
            .sidebar.open { transform: translateX(0); }
        }
    </style>
</head>
<body class="bg-gray-50">

    <div class="flex h-screen overflow-hidden">
        <?php include 'sidebar.php'; ?>
        
        <div class="main-content flex-1 overflow-auto">
            <?php include 'header.php'; ?>
            <main class="p-4">
                <?= $content ?>
            </main>
        </div>
    </div>

</body>
</html>