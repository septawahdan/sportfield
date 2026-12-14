import DataTable from 'datatables.net-dt';

document.addEventListener('DOMContentLoaded', function () {
    ['tb_lapangan', 'tb_users'].forEach(function (id) {
        const tabel = document.getElementById(id);

        if (tabel) {
            new DataTable(tabel, {
                pageLength: 5,
                lengthMenu: [5, 10, 25, 50],
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    zeroRecords: 'Data tidak ditemukan',
                    paginate: {
                        previous: 'Sebelumnya',
                        next: 'Berikutnya'
                    }
                }
            });
        }
    });
});