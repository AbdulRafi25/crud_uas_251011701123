(function ($) {
    'use strict';

    // jQuery DataTables pada daftar Rekam Medis
    var $tabel = $('#tabel-rekam-medis');
    if ($tabel.length) {
        var options = {
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [[6, 'desc']],
            columnDefs: [
                { orderable: false, searchable: false, targets: [0, 2, 7] }
            ],
            language: {
                search: 'Cari data:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Menampilkan 0 sampai 0 dari 0 data',
                infoFiltered: '(difilter dari _MAX_ total data)',
                zeroRecords: 'Tidak ada data rekam medis yang cocok.',
                emptyTable: 'Belum ada data rekam medis tersimpan.',
                paginate: {
                    first: 'Awal',
                    last: 'Akhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        };

        var table = null;
        if ($.fn && $.fn.DataTable) {
            table = $tabel.DataTable(options);
        } else if (typeof window.DataTable === 'function') {
            table = new window.DataTable('#tabel-rekam-medis', options);
        }

        // Nomor urut otomatis mengikuti hasil pencarian/pengurutan
        if (table) {
            table.on('order.dt search.dt draw.dt', function () {
                var i = 1;
                table.cells(null, 0, { search: 'applied', order: 'applied' }).every(function () {
                    this.data(i++);
                });
            });
            table.draw(false);
        }
    }

    // Preview gambar saat memilih file
    $('#gambar').on('change', function () {
        var file = this.files && this.files[0];
        if (!file) {
            return;
        }

        $('#nama-file-gambar').text(file.name);

        if (file.type.indexOf('image/') === 0) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#preview-gambar').attr('src', e.target.result).removeClass('d-none');
            };
            reader.readAsDataURL(file);
        }
    });

    // Modal konfirmasi hapus menggunakan Bootstrap 5 Modal
    var modalEl = document.getElementById('modal-hapus');
    if (modalEl && window.bootstrap) {
        var deleteModal = window.bootstrap.Modal.getOrCreateInstance(modalEl);

        $(document).on('click', '[data-delete-url]', function () {
            $('#form-hapus').attr('action', $(this).data('delete-url'));
            $('#hapus-label').text($(this).data('delete-label') || 'ini');
            deleteModal.show();
        });
    }
})(jQuery);
