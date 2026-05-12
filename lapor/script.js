function logout(){
    localStorage.removeItem("role");
    window.location.href = "login.html";
}