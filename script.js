const themeIcon = document.getElementById("themeIcon");

themeIcon.addEventListener("click", () => {
    document.body.classList.toggle("dark");

    if (document.body.classList.contains("dark")) {
        themeIcon.innerText = "light_mode";
    } else {
        themeIcon.innerText = "dark_mode";
    }
});
