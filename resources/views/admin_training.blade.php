<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Data - AI Mentor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="flex min-h-screen">
        @include('admin_sidebar')

        <main class="flex-1 ml-64 p-8">
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900">Training Data Management</h1>
                <p class="text-gray-500 text-sm">Upload dan kelola materi PDF untuk AI Mentor.</p>
            </div>

            <div class="bg-white p-10 rounded-2xl shadow-sm border border-gray-100 text-center">
                <div class="w-20 h-20 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-4 text-indigo-600 text-3xl">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Fitur Training Belum Aktif</h3>
                <p class="text-gray-500 max-w-md mx-auto mb-6">Halaman ini nantinya digunakan untuk Admin mengupload PDF materi yang akan dipelajari oleh AI.</p>
                <button class="px-5 py-2.5 bg-gray-200 text-gray-600 rounded-xl font-semibold cursor-not-allowed">
                    Segera Hadir
                </button>
            </div>
        </main>
    </div>

</body>
</html>