function validasiLogin(){

    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value.trim();

    if(username === "" || password ===""){
        alert("Username dan password wajib diisi")
        return false;
    }
    return true;
}
document.addEventListener("DOMContentLoaded", function () {
    const wadahItem = document.getElementById("wadah-item");
    const btnTambah = document.getElementById("btnTambahBaris");

    if (wadahItem && btnTambah) {
        btnTambah.addEventListener("click", function () {
            const barisPertama = wadahItem.querySelector(".baris-item");
            const barisBaru = barisPertama.cloneNode(true);

            barisBaru.querySelector(".pilih-obat").value = "";
            barisBaru.querySelector(".input-jumlah").value = 1;
            barisBaru.querySelector(".input-subtotal").value = "0";

            wadahItem.appendChild(barisBaru);
            if (typeof pasangEventBaris === "function") {
                pasangEventBaris(barisBaru);
            }
        });

        wadahItem.addEventListener("click", function (e) {
            if (e.target.classList.contains("btn-hapus-baris")) {
                const semuaBaris = wadahItem.querySelectorAll(".baris-item");
                if (semuaBaris.length > 1) {
                    e.target.closest(".baris-item").remove();
                    if (typeof hitungTotalKeseluruhan === "function") {
                        hitungTotalKeseluruhan();
                    }
                } else {
                    alert("Minimal harus ada 1 item obat dalam transaksi!");
                }
            }
        });
    }
});
function hitungTotalKeseluruhan() {
    let total = 0;
    document.querySelectorAll(".input-subtotal").forEach(function (el) {
        total += parseFloat(el.value) || 0;
    });
    const tampilanTotal = document.getElementById("tampilan-total");
    if (tampilanTotal) {
        tampilanTotal.textContent = "Rp " + total.toLocaleString("id-ID");
    }
}

function hitungBaris(baris) {
    const selectObat = baris.querySelector(".pilih-obat");
    const opsiTerpilih = selectObat.options[selectObat.selectedIndex];
    const harga = parseFloat(opsiTerpilih.getAttribute("data-harga")) || 0;
    const jumlah = parseInt(baris.querySelector(".input-jumlah").value, 10) || 0;

    baris.querySelector(".input-subtotal").value = harga * jumlah;
    hitungTotalKeseluruhan();
}

function pasangEventBaris(baris) {
    baris.querySelector(".pilih-obat").addEventListener("change", function () {
        hitungBaris(baris);
    });
    baris.querySelector(".input-jumlah").addEventListener("input", function () {
        hitungBaris(baris);
    });
}

document.querySelectorAll(".baris-item").forEach(pasangEventBaris);
function validasiTransaksi() {
    const semuaBaris = document.querySelectorAll(".baris-item");
    for (let i = 0; i < semuaBaris.length; i++) {
        const baris = semuaBaris[i];
        const selectObat = baris.querySelector(".pilih-obat");
        const opsiTerpilih = selectObat.options[selectObat.selectedIndex];

        if (selectObat.value === "") {
            alert("Semua baris obat wajib dipilih!");
            return false;
        }

        const stok = parseInt(opsiTerpilih.getAttribute("data-stok"), 10) || 0;
        const jumlah = parseInt(baris.querySelector(".input-jumlah").value, 10);

        if (isNaN(jumlah) || jumlah <= 0) {
            alert("Jumlah obat harus lebih dari 0!");
            return false;
        }

        if (jumlah > stok) {
            alert("Jumlah beli melebihi stok tersedia (" + stok + ")!");
            return false;
        }
    }
    return true;
}