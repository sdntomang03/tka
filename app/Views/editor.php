<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Summernote Upload CI4</title>

    <meta name="csrf-token-name" content="<?= csrf_token() ?>">
    <meta name="csrf-token-hash" content="<?= csrf_hash() ?>">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <h2>Contoh Summernote Upload di CodeIgniter 4</h2>
                <p>Coba seret (drag) gambar atau klik ikon gambar untuk mengunggah.</p>

                <textarea id="mySummernote" name="konten"></textarea>

            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>

    <script>
        $(document).ready(function() {

            // Ambil info CSRF dari meta tag
            var csrfName = $('meta[name="csrf-token-name"]').attr('content');
            var csrfHash = $('meta[name="csrf-token-hash"]').attr('content');

            $('#mySummernote').summernote({
                height: 300,
                callbacks: {
                    /**
                     * @param {File[]} files - Array file yang di-upload
                     */
                    onImageUpload: function(files) {
                        // Panggil fungsi uploadImage untuk setiap file
                        // Summernote biasanya hanya menangani satu per satu
                        uploadImage(files[0]);
                    }
                }
            });

            /**
             * Fungsi untuk mengunggah gambar via AJAX
             * @param {File} file - File gambar yang akan diunggah
             */
            function uploadImage(file) {
                var formData = new FormData();
                formData.append('image', file);

                // Tambahkan token CSRF ke FormData
                // Ambil hash terbaru setiap kali mau upload
                formData.append(csrfName, $('meta[name="csrf-token-hash"]').attr('content'));

                $.ajax({
                    url: "<?= base_url('upload/summernote') ?>", // URL ke controller CI4
                    method: "POST",
                    data: formData,
                    contentType: false, // Penting: jangan set contentType
                    processData: false, // Penting: jangan proses data
                    dataType: 'json', // Harapkan JSON sebagai balasan

                    success: function(response) {
                        // Selalu perbarui hash CSRF setelah setiap request
                        $('meta[name="csrf-token-hash"]').attr('content', response.csrf_hash);

                        if (response.success) {
                            // Sisipkan gambar ke editor
                            $('#mySummernote').summernote('insertImage', response.url);
                            console.log('Gambar berhasil diunggah: ' + response.url);
                        } else {
                            console.error('Gagal upload:', response.error);
                            alert('Gagal mengunggah gambar: ' + response.error);
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error('AJAX error:', textStatus, errorThrown);
                        alert('Terjadi kesalahan AJAX saat mengunggah gambar.');

                        // Jika error karena CSRF, coba ambil hash baru dari respons (jika ada)
                        try {
                            var newResponse = JSON.parse(jqXHR.responseText);
                            if (newResponse.csrf_hash) {
                                $('meta[name="csrf-token-hash"]').attr('content', newResponse.csrf_hash);
                            }
                        } catch (e) {
                            // Biarkan
                        }
                    }
                });
            }
        });
    </script>

</body>

</html>