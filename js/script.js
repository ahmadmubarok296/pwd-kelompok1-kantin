/* ===== JS TRANSAKSI (Caca) ===== */
const formTransaksi = document.getElementById("form-transaksi");

if (formTransaksi) {
    const daftarHarga = document.querySelectorAll(".harga-item");
    const daftarJumlah = document.querySelectorAll(".jumlah-item");
    const daftarSubtotal = document.querySelectorAll(".subtotal-item");
    const totalHarga = document.getElementById("total-harga");

    function hitungTotalTransaksi() {
        let total = 0;

        for (let i = 0; i < daftarJumlah.length; i++) {
            let jumlah = Number(daftarJumlah[i].value);
            if (jumlah < 0) {
                jumlah = 0;
                daftarJumlah[i].value = 0;
            }

            const harga = Number(daftarHarga[i].value);
            const subtotal = harga * jumlah;

            daftarSubtotal[i].textContent = subtotal;
            total = total + subtotal;
        }

        totalHarga.textContent = total;
    }

    for (let i = 0; i < daftarJumlah.length; i++) {
        daftarJumlah[i].addEventListener("input", hitungTotalTransaksi);
        daftarJumlah[i].addEventListener("change", hitungTotalTransaksi);
    }

    formTransaksi.addEventListener("submit", function (event) {
        let totalItem = 0;

        for (let i = 0; i < daftarJumlah.length; i++) {
            totalItem = totalItem + Number(daftarJumlah[i].value);
        }

        const jamAmbil = document.getElementById("jam_ambil");

        if (totalItem <= 0) {
            event.preventDefault();
            alert("Pilih minimal 1 menu dengan jumlah lebih dari 0.");
            return;
        }

        if (jamAmbil && jamAmbil.value === "") {
            event.preventDefault();
            alert("Jam pengambilan wajib diisi.");
            return;
        }
    });

    hitungTotalTransaksi();
}
// ==== Logout (Ahmad) ====
function logout() {
    return confirm("Apakah kamu yakin ingin logout?")
}

/* ==== Bagian Menu (Nadia) ==== */
const formMenu = document.getElementById("form-menu");

if (formMenu) {
    formMenu.addEventListener("submit", function (event) {
        const inputNama  = document.getElementById("nama_menu");
        const inputHarga = document.getElementById("harga");
        const pesanError = document.getElementById("pesan-error-menu");
        const harga      = Number(inputHarga.value);

        let pesan = "";

        if (inputNama.value === "") {
            pesan = "Nama menu wajib diisi.";
        } else if (inputHarga.value === "" || harga <= 0) {
            pesan = "Harga harus lebih dari 0.";
        }

        if (pesan !== "") {
            event.preventDefault();
            pesanError.textContent = pesan;
            pesanError.hidden = false;
        } else {
            pesanError.textContent = "";
            pesanError.hidden = true;
        }
    });
}