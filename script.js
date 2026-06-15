function toggleDarkMode() {

    const body = document.body;
    const btn = document.querySelector(".toggle-btn");

    body.classList.toggle("dark-mode");

    const darkAtivo = body.classList.contains("dark-mode");

    localStorage.setItem("modo", darkAtivo ? "dark" : "light");

    btn.textContent = darkAtivo ? "☀️" : "🌙";
}

document.addEventListener("DOMContentLoaded", () => {

    const modoSalvo = localStorage.getItem("modo");
    const btn = document.querySelector(".toggle-btn");

    if(modoSalvo === "dark"){
        document.body.classList.add("dark-mode");
        btn.textContent = "☀️";
    }
    else{
        btn.textContent = "🌙";
    }

});