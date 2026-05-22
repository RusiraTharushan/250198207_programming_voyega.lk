function toggleTheme() {

    let currentTheme = document.documentElement.getAttribute("data-theme");

    if(currentTheme == "dark") {

        document.documentElement.removeAttribute("data-theme");

        localStorage.setItem("theme", "light");

    } else {

        document.documentElement.setAttribute("data-theme", "dark");

        localStorage.setItem("theme", "dark");
    }
}

let savedTheme = localStorage.getItem("theme");

if(savedTheme == "dark") {

    document.documentElement.setAttribute("data-theme", "dark");

}

let themeButton = document.querySelector(".theme-toggle");

if(themeButton) {

    themeButton.onclick = toggleTheme;

}