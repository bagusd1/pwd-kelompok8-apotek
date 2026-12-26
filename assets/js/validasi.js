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