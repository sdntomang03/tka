<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-50 font-sans antialiased">

    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="w-full max-w-2xl bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">

            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-8 py-6">
                <div class="flex items-center justify-between text-white">
                    <div>
                        <h1 class="text-2xl font-bold">Edit Pengguna</h1>
                        <p class="text-blue-100 text-sm mt-1">Perbarui informasi akun dan hak akses pengguna.</p>
                    </div>
                    <i class="fas fa-user-edit text-4xl opacity-20"></i>
                </div>
            </div>

            <div class="p-8">

                <?php if (session()->has('errors')) : ?>
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg">
                        <p class="font-bold text-sm mb-1">Terjadi Kesalahan:</p>
                        <ul class="list-disc list-inside text-xs">
                            <?php foreach (session('errors') as $error) : ?>
                                <li><?= $error ?></li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                <?php endif ?>

                <form action="/admin/user/update/<?= $user->id ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-700 flex items-center">
                                <i class="fas fa-at mr-2 text-gray-400 text-xs"></i> Username
                            </label>
                            <input type="text" name="username"
                                value="<?= old('username', $user->username) ?>"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all placeholder-gray-400"
                                placeholder="Contoh: budisudaryanto">
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-700 flex items-center">
                                <i class="fas fa-envelope mr-2 text-gray-400 text-xs"></i> Email Pengguna
                            </label>
                            <input type="email" name="email"
                                value="<?= old('email', $user->email) ?>"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all placeholder-gray-400"
                                placeholder="email@domain.com">
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-700 flex items-center">
                                <i class="fas fa-shield-alt mr-2 text-gray-400 text-xs"></i> Role / Peran
                            </label>
                            <div class="relative">
                                <select name="group" class="w-full px-4 py-2 border border-gray-300 rounded-lg appearance-none focus:ring-2 focus:ring-blue-500 outline-none bg-white transition-all">
                                    <?php foreach ($groups as $g): ?>
                                        <option value="<?= $g['id'] ?>" <?= ($g['id'] == $currentGroup) ? 'selected' : '' ?>>
                                            <?= ucfirst($g['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none text-gray-400">
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-700 flex items-center">
                                <i class="fas fa-key mr-2 text-gray-400 text-xs"></i> Password Baru
                            </label>
                            <input type="password" name="password"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all placeholder-gray-400"
                                placeholder="Isi hanya jika ingin ganti">
                            <p class="text-[10px] text-gray-500 leading-tight">Biarkan kosong jika Anda tidak ingin mengubah password.</p>
                        </div>

                    </div>

                    <div class="mt-10 pt-6 border-t border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <a href="/admin/users" class="flex items-center justify-center text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">
                            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar
                        </a>

                        <div class="flex gap-3">
                            <button type="reset" class="flex-1 md:flex-none px-6 py-2.5 text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-all">
                                Reset
                            </button>
                            <button type="submit" class="flex-1 md:flex-none px-8 py-2.5 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-0.5">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>

</body>

</html>