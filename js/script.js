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

    hitungTotalTransaksi();
}
