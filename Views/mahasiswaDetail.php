<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-3xl">
        <div class="bg-white rounded-lg shadow-md p-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Detail Mahasiswa</h1>
            
            <div class="space-y-4">
                <div class="border-b border-gray-200 pb-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="text-sm font-medium text-gray-700">NIM</div>
                        <div class="md:col-span-2 text-sm text-gray-900">
                            <?php echo htmlspecialchars($mahasiswa['nim'] ?? ''); ?>
                        </div>
                    </div>
                </div>
                
                <div class="border-b border-gray-200 pb-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="text-sm font-medium text-gray-700">Nama</div>
                        <div class="md:col-span-2 text-sm text-gray-900">
                            <?php echo htmlspecialchars($mahasiswa['nama'] ?? ''); ?>
                        </div>
                    </div>
                </div>
                
                <div class="border-b border-gray-200 pb-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="text-sm font-medium text-gray-700">Email</div>
                        <div class="md:col-span-2 text-sm text-gray-900">
                            <?php echo htmlspecialchars($mahasiswa['email'] ?? ''); ?>
                        </div>
                    </div>
                </div>
                
                <div class="border-b border-gray-200 pb-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="text-sm font-medium text-gray-700">Jurusan</div>
                        <div class="md:col-span-2 text-sm text-gray-900">
                            <?php echo htmlspecialchars($mahasiswa['jurusan'] ?? '-'); ?>
                        </div>
                    </div>
                </div>
                
                <?php if (isset($mahasiswa['angkatan'])): ?>
                <div class="border-b border-gray-200 pb-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="text-sm font-medium text-gray-700">Angkatan</div>
                        <div class="md:col-span-2 text-sm text-gray-900">
                            <?php echo htmlspecialchars($mahasiswa['angkatan'] ?? '-'); ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if (isset($mahasiswa['nohp'])): ?>
                <div class="border-b border-gray-200 pb-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="text-sm font-medium text-gray-700">NoHP</div>
                        <div class="md:col-span-2 text-sm text-gray-900">
                            <?php echo htmlspecialchars($mahasiswa['nohp'] ?? '-'); ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="mt-8 pt-6 border-t border-gray-200">
                <a href="index.php" 
                   class="inline-block bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-6 rounded-lg shadow-md transition duration-200">
                    ← Kembali ke Daftar Mahasiswa
                </a>
            </div>
        </div>
    </div>
</body>
</html>
