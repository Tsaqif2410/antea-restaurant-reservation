import Alpine from 'alpinejs';
import Swal from 'sweetalert2';
import DataTable from 'datatables.net-dt';
import 'datatables.net-dt/css/dataTables.dataTables.css';

// Mengimpor library FullCalendar beserta plugin tampilan dan interaksi.
import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import interactionPlugin from '@fullcalendar/interaction';

// Mendaftarkan library ke objek window agar dapat diakses secara global.
window.Alpine = Alpine;
window.Swal = Swal;
window.DataTable = DataTable;
window.FullCalendar = Calendar;
window.FullCalendarDayGrid = dayGridPlugin;
window.FullCalendarInteraction = interactionPlugin;

// Menjalankan Alpine.js untuk mengaktifkan interaksi pada halaman.
Alpine.start();

// ==========================================
// KONFIGURASI DATATABLES
// ==========================================

// Mengatur jumlah data, pilihan jumlah baris, dan bahasa tabel.
const dataTableConfig = {
    pageLength: 10,
    lengthMenu: [5, 10, 25, 50],
    language: {
        search: 'Cari:',
        lengthMenu: 'Tampilkan _MENU_ data',
        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
        infoEmpty: 'Tidak ada data',
        zeroRecords: 'Data tidak ditemukan',
        emptyTable: 'Belum ada data',
        paginate: {
            first: 'Pertama',
            last: 'Terakhir',
            next: 'Selanjutnya',
            previous: 'Sebelumnya'
        }
    }
};

// Menjalankan DataTables setelah struktur halaman selesai dimuat.
document.addEventListener('DOMContentLoaded', function () {

    // Mengambil elemen tabel menu dan reservasi berdasarkan ID.
    const menuTable = document.querySelector('#menu-table');
    const reservationTable = document.querySelector('#reservation-table');

    // Mengaktifkan DataTables jika tabel menu tersedia.
    if (menuTable) {
        new DataTable(menuTable, dataTableConfig);
    }

    // Mengaktifkan DataTables jika tabel reservasi tersedia.
    if (reservationTable) {
        new DataTable(reservationTable, dataTableConfig);
    }
});

// ==========================================
// KONFIGURASI FULLCALENDAR
// ==========================================

// Mengambil elemen kalender reservasi pada halaman admin.
const calendarElement = document.querySelector('#reservation-calendar');

if (calendarElement) {

    // Menentukan warna tampilan kalender berdasarkan status reservasi.
    const statusColors = {
        pending: {
            background: '#FFF3D9',
            border: '#D99A2B',
            text: '#94600D'
        },
        confirmed: {
            background: '#E8F5E9',
            border: '#4D9B5D',
            text: '#28663A'
        },
        cancelled: {
            background: '#F0EFED',
            border: '#99918A',
            text: '#625D57'
        },
        rejected: {
            background: '#FCE8E6',
            border: '#D45A50',
            text: '#A33A32'
        },
    };

    // Membuat kalender dengan konfigurasi tampilan dan sumber data.
    const calendar = new FullCalendar(calendarElement, {
        plugins: [
            FullCalendarDayGrid,
            FullCalendarInteraction
        ],

        // Mengatur tampilan awal, bahasa, tinggi, dan jumlah event.
        initialView: 'dayGridMonth',
        locale: 'id',
        height: 'auto',
        dayMaxEvents: 3,
        eventDisplay: 'block',
        displayEventTime: false,

        // Mengatur posisi navigasi dan pilihan tampilan kalender.
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,dayGridWeek,dayGridDay'
        },

        // Mengubah teks tombol kalender ke Bahasa Indonesia.
        buttonText: {
            today: 'Hari Ini',
            month: 'Bulan',
            week: 'Minggu',
            day: 'Hari'
        },

        // Mengambil data event reservasi dari endpoint admin.
        events: '/admin/calendar/events',

        // ======================================
        // KELAS EVENT BERDASARKAN STATUS
        // ======================================

        // Memberikan class CSS sesuai status setiap reservasi.
        eventClassNames: function (arg) {
            const status = String(arg.event.extendedProps.status || '')
                .toLowerCase()
                .trim();

            return [
                'antea-event',
                `antea-event-${status}`
            ];
        },

        // ======================================
        // WARNA EVENT DAN TEKS
        // ======================================

        // Mengatur warna elemen kalender setelah event ditampilkan.
        eventDidMount: function (info) {
            const status = String(info.event.extendedProps.status || '')
                .toLowerCase()
                .trim();

            // Mengambil konfigurasi warna sesuai status reservasi.
            const colors = statusColors[status];

            // Menghentikan proses jika status tidak memiliki konfigurasi warna.
            if (!colors) {
                return;
            }

            // Mengatur warna latar dan garis event.
            info.el.style.setProperty(
                'background-color',
                colors.background,
                'important'
            );

            info.el.style.setProperty(
                'border-left',
                `3px solid ${colors.border}`,
                'important'
            );

            // Mengatur warna teks pada elemen utama.
            info.el.style.setProperty(
                'color',
                colors.text,
                'important'
            );

            info.el.style.setProperty(
                '--fc-event-text-color',
                colors.text,
                'important'
            );

            // Menyamakan warna teks seluruh elemen di dalam event.
            info.el.querySelectorAll('*').forEach(function (element) {
                element.style.setProperty(
                    'color',
                    colors.text,
                    'important'
                );

                element.style.setProperty(
                    'opacity',
                    '1',
                    'important'
                );
            });
        },

        // ======================================
        // TAMPILAN INFORMASI RESERVASI
        // ======================================

        // Mengatur informasi yang ditampilkan pada setiap event kalender.
        eventContent: function (arg) {
            const event = arg.event;
            const props = event.extendedProps;

            // Membuat elemen pembungkus informasi reservasi.
            const wrapper = document.createElement('div');
            wrapper.className = 'antea-event-content';

            // Membuat elemen untuk menampilkan waktu reservasi.
            const time = document.createElement('span');
            time.className = 'antea-event-time';

            time.textContent = event.start
                ? event.start.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                })
                : '';

            // Membuat elemen untuk menampilkan nama pelanggan.
            const customer = document.createElement('span');
            customer.className = 'antea-event-customer';

            customer.textContent =
                props.customer || event.title || 'Reservasi';

            // Memasukkan waktu dan nama pelanggan ke elemen pembungkus.
            wrapper.appendChild(time);
            wrapper.appendChild(customer);

            return {
                domNodes: [wrapper]
            };
        },

        // ======================================
        // DETAIL RESERVASI SAAT EVENT DIKLIK
        // ======================================

        // Menampilkan informasi reservasi ketika event kalender diklik.
        eventClick: function (info) {
            const event = info.event;
            const props = event.extendedProps;

            // Mengambil waktu mulai reservasi untuk ditampilkan.
            const eventTime = event.start
                ? event.start.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                })
                : '-';

            // Membuat elemen untuk menampung detail reservasi.
            const details = document.createElement('div');
            details.className = 'antea-swal-details';

            // Menyiapkan informasi pelanggan, meja, tamu, status, dan waktu.
            const information = [
                ['Pelanggan', props.customer || '-'],
                ['Meja', props.table || '-'],
                ['Jumlah Tamu', `${props.guest_count ?? '-'} orang`],
                ['Status', props.status || '-'],
                ['Waktu', eventTime]
            ];

            // Menampilkan setiap informasi dalam baris terpisah.
            information.forEach(([label, value]) => {
                const row = document.createElement('p');
                const strong = document.createElement('strong');

                strong.textContent = `${label}: `;

                row.appendChild(strong);
                row.appendChild(
                    document.createTextNode(String(value))
                );

                details.appendChild(row);
            });

            // Menampilkan detail reservasi menggunakan SweetAlert2.
            Swal.fire({
                title: 'Detail Reservasi',
                html: details,
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Lihat Detail Reservasi',
                cancelButtonText: 'Tutup',
                confirmButtonColor: '#B77B45',
                cancelButtonColor: '#80614A'
            }).then((result) => {

                // Mengarahkan admin ke halaman detail jika tombol konfirmasi dipilih.
                if (result.isConfirmed) {
                    window.location.href =
                        `/admin/reservations/${event.id}`;
                }
            });
        }
    });

    // Menampilkan kalender pada halaman admin.
    calendar.render();
}
