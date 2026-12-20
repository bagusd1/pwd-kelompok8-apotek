function validasiLogin(){

    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value.trim();

    if(username === "" || password ===""){
        alert("Username dan password wajib diisi")
        return false;
    }
    return true;
}