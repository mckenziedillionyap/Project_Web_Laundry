// -- Search -- //
// - Cari kotak pencarian dan semua baris tabel. 
// Setiap kali pengguna mengetik huruf, ambil teks yang diketik, lalu periksa setiap baris 
// — kalau barisnya mengandung teks yang dicari, tampilkan. Kalau tidak, sembunyikan.
const search = document.querySelector(".search");
const rows = document.querySelectorAll(".table tbody tr");

search.addEventListener("keyup", function () {

    const value = search.value.toLowerCase();

    rows.forEach(row => {

        const text = row.textContent.toLowerCase();

        if (text.includes(value)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }

    });

});



// -- Hapus -- //
// - Cari semua tombol Delete. Kalau salah satu diklik, munculkan popup konfirmasi "Yakin mau hapus?". 
// Kalau pengguna klik OK, cari baris tabel yang berisi tombol itu dan hapus dari halaman.

const deletes = document.querySelectorAll(".delete");

deletes.forEach(button => {

    button.addEventListener("click", function () {

        const confirmDelete = confirm("Are you sure you want to delete this?");

        if (confirmDelete) {
            this.closest("tr").remove();
        }

    });

});

// -- Pagination -- //
// - Cari semua angka halaman (1, 2, 3). Kalau salah satu diklik, hapus highlight dari semua angka, lalu kasih highlight hanya ke angka yang diklik. 
// Itu saja, cuman tampilan, datanya tidak berubah sama sekali.


const pages = document.querySelectorAll(".page");

pages.forEach(page => {

    page.addEventListener("click", function () {

        pages.forEach(p => p.classList.remove("active"));

        this.classList.add("active");

    });

});


