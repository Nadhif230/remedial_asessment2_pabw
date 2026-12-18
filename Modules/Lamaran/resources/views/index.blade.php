@extends('layouts.main')

@section('title', 'Lamaran')

@section('content')
    <h2>{{ $isAdmin ? 'Semua Lamaran' : 'Lamaran Saya' }}</h2>

    @if (! $isAdmin)
        @if ($lowongans->isEmpty())
            <p>Belum ada lowongan. Silakan periksa kembali nanti.</p>
        @else
            <form id="lamaran-form" enctype="multipart/form-data">
                @csrf
                <input id="lamaran-id" type="hidden" name="id">
                <p>
                    <label for="lowongan_id">Lowongan</label><br>
                    <select id="lowongan_id" name="lowongan_id" required>
                        <option value="">Pilih lowongan</option>
                        @foreach ($lowongans as $lowongan)
                            <option value="{{ $lowongan->id }}">{{ $lowongan->posisi }} — {{ $lowongan->perusahaan }} ({{ $lowongan->lokasi_kerja }})</option>
                        @endforeach
                    </select>
                    <br><span class="field-error" data-field="lowongan_id"></span>
                </p>
                <p>
                    <label for="deskripsi_lamaran">Deskripsi singkat</label><br>
                    <textarea id="deskripsi_lamaran" name="deskripsi_lamaran" rows="4" required></textarea>
                    <br><span class="field-error" data-field="deskripsi_lamaran"></span>
                </p>
                <p>
                    <label for="cv_file">CV (PDF, DOC, DOCX; maksimal 2 MB)</label><br>
                    <input id="cv_file" name="cv_file" type="file" accept=".pdf,.doc,.docx">
                    <br><span class="field-error" data-field="cv_file"></span>
                    <br><span id="current-cv"></span>
                </p>
                <p id="form-message" role="status"></p>
                <button id="submit-lamaran" type="submit">Kirim Lamaran</button>
                <button id="cancel-edit" type="button" hidden>Batal Edit</button>
            </form>
        @endif
    @endif

    <p id="loading-message" role="status">Memuat lamaran...</p>
    <p id="list-message" role="status"></p>
    <table id="lamaran-table" hidden>
        <thead>
            <tr>
                @if ($isAdmin)<th>Pelamar</th>@endif
                <th>Lowongan</th>
                <th>Deskripsi lamaran</th>
                <th>CV</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="lamaran-list"></tbody>
    </table>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script>
        $(function () {
            const form = $('#lamaran-form');
            const isAdmin = @json($isAdmin);
            const csrfToken = @json(csrf_token());

            function escapeHtml(value) {
                return $('<span>').text(value ?? '').html();
            }

            function loadLamarans() {
                $('#loading-message').prop('hidden', false).text('Memuat lamaran...');
                $('#list-message').text('');

                $.ajax({
                    url: @json(route('lamaran.data')),
                    method: 'GET',
                    dataType: 'json'
                }).done(function (response) {
                    const rows = response.data.map(function (item) {
                        const cv = item.cv_url
                            ? '<a href="' + escapeHtml(item.cv_url) + '" target="_blank" rel="noopener">Lihat CV</a>'
                            : 'Tidak ada CV';
                        let actions = '';

                        if (item.can_edit) {
                            actions += '<button type="button" class="edit-lamaran" data-id="' + item.id + '">Edit</button> ';
                        }
                        if (item.can_delete) {
                            actions += '<button type="button" class="delete-lamaran" data-id="' + item.id + '">Hapus</button>';
                        }

                        return '<tr>' +
                            (isAdmin ? '<td>' + escapeHtml(item.user_name) + '</td>' : '') +
                            '<td>' + escapeHtml(item.posisi) + ' — ' + escapeHtml(item.perusahaan) + '</td>' +
                            '<td>' + escapeHtml(item.deskripsi_lamaran) + '</td>' +
                            '<td>' + cv + '</td>' +
                            '<td>' + escapeHtml(item.created_at) + '</td>' +
                            '<td>' + actions + '</td></tr>';
                    });

                    $('#lamaran-list').html(rows.join(''));
                    $('#loading-message').prop('hidden', true);
                    $('#lamaran-table').prop('hidden', rows.length === 0);
                    if (rows.length === 0) {
                        $('#list-message').text('Belum ada lamaran.');
                    }
                }).fail(function () {
                    $('#loading-message').prop('hidden', true);
                    $('#list-message').text('Lamaran gagal dimuat. Muat ulang halaman untuk mencoba kembali.');
                });
            }

            function resetForm() {
                form[0].reset();
                $('#lamaran-id').val('');
                $('#current-cv').empty();
                $('.field-error').text('');
                $('#form-message').text('');
                $('#submit-lamaran').text('Kirim Lamaran');
                $('#cancel-edit').prop('hidden', true);
            }

            function fillForm(item) {
                $('#lamaran-id').val(item.id);
                $('#lowongan_id').val(item.lowongan_id);
                $('#deskripsi_lamaran').val(item.deskripsi_lamaran);
                $('#cv_file').val('');
                $('#current-cv').text(item.nama_cv ? 'CV saat ini: ' + item.nama_cv + ' (unggah file baru untuk menggantinya)' : 'CV saat ini: tidak ada');
                $('#submit-lamaran').text('Simpan Perubahan');
                $('#cancel-edit').prop('hidden', false);
                $('#form-message').text('Mengubah lamaran #' + item.id);
                form[0].scrollIntoView({behavior: 'smooth'});
            }

            if (form.length) {
                form.on('submit', function (event) {
                    event.preventDefault();
                    $('.field-error').text('');
                    $('#form-message').text('Menyimpan lamaran...');
                    $('#submit-lamaran').prop('disabled', true);

                    const id = $('#lamaran-id').val();
                    const payload = new FormData(form[0]);
                    if (id) {
                        payload.append('_method', 'PUT');
                    }

                    $.ajax({
                        url: id ? @json(url('/lamaran')) + '/' + encodeURIComponent(id) : @json(route('lamaran.store')),
                        method: 'POST',
                        data: payload,
                        processData: false,
                        contentType: false,
                        dataType: 'json',
                        headers: {'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json'}
                    }).done(function (response) {
                        resetForm();
                        $('#form-message').text(response.message);
                        loadLamarans();
                    }).fail(function (xhr) {
                        const response = xhr.responseJSON || {};
                        if (xhr.status === 422 && response.errors) {
                            $.each(response.errors, function (field, messages) {
                                $('.field-error[data-field="' + field + '"]').text(messages[0]);
                            });
                            $('#form-message').text('Periksa kembali data yang diisi.');
                        } else {
                            $('#form-message').text(response.message || 'Lamaran gagal disimpan. Silakan coba kembali.');
                        }
                    }).always(function () {
                        $('#submit-lamaran').prop('disabled', false);
                    });
                });

                $('#cancel-edit').on('click', resetForm);

                $('#lamaran-list').on('click', '.edit-lamaran', function () {
                    const id = $(this).data('id');
                    $.getJSON(@json(route('lamaran.data'))).done(function (response) {
                        const lamaran = response.data.find(function (entry) {
                            return entry.id === id;
                        });
                        if (lamaran) {
                            fillForm(lamaran);
                        }
                    }).fail(function () {
                        $('#form-message').text('Data lamaran gagal dimuat untuk diedit.');
                    });
                });

                $('#lamaran-list').on('click', '.delete-lamaran', function () {
                    const id = $(this).data('id');
                    if (!window.confirm('Hapus lamaran ini?')) {
                        return;
                    }

                    $.ajax({
                        url: @json(url('/lamaran')) + '/' + encodeURIComponent(id),
                        method: 'DELETE',
                        dataType: 'json',
                        headers: {'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json'}
                    }).done(function (response) {
                        $('#list-message').text(response.message);
                        loadLamarans();
                    }).fail(function (xhr) {
                        $('#list-message').text((xhr.responseJSON || {}).message || 'Lamaran gagal dihapus.');
                    });
                });
            }

            loadLamarans();
        });
    </script>
@endsection
