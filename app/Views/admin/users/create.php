<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-50 antialiased">

    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="w-full max-w-2xl bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">

            <div class="bg-gradient-to-r from-green-600 to-teal-700 px-8 py-6">
                <div class="flex items-center justify-between text-white">
                    <div>
                        <h1 class="text-2xl font-bold">Tambah User</h1>
                        <p class="text-green-100 text-sm mt-1">Buat akun baru dan tentukan hak aksesnya.</p>
                    </div>
                    <i class="fas fa-user-plus text-4xl opacity-20"></i>
                </div>
            </div>

            <div class="p-8">
                <?php if (session()->has('errors')) : ?>
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg">
                        <ul class="list-disc list-inside text-sm">
                            <?php foreach (session('errors') as $error) : ?>
                                <li><?= $error ?></li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                <?php endif ?>

                <form action="/admin/user/store" method="post">
                    <?= csrf_field() ?>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-700">Username</label>
                            <input type="text" name="username" value="<?= old('username') ?>"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none transition-all"
                                placeholder="budi123" required>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-700">Email</label>
                            <input type="email" name="email" value="<?= old('email') ?>"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none transition-all"
                                placeholder="budi@example.com" required>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-700">Role / Grup</label>
                            <select name="group" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none bg-white transition-all">
                                <option value="" disabled selected>Pilih Role</option>
                                <?php foreach ($groups as $g): ?>
                                    <option value="<?= $g['name'] ?>"><?= ucfirst($g['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-700">Password</label>
                            <input type="password" name="password"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none transition-all"
                                placeholder="Min. 8 karakter" required>
                        </div>
                    </div>

                    <div class="mt-10 pt-6 border-t border-gray-100 flex justify-between items-center">
                        <a href="/admin/users" class="text-sm text-gray-500 hover:text-gray-800 transition-colors">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                        <button type="submit" class="px-8 py-2.5 bg-green-600 text-white font-semibold rounded-lg shadow-lg hover:bg-green-700 transition-all transform hover:-translate-y-0.5">
                            Simpan User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>

</html>