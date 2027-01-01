const button=document.getElementById("ld-btn");
button.addEventListener("click",
    function(){
        document.body.classList.toggle("dark-mode");
        if (document.body.classList.contains("dark-mode")) {
        button.innerHTML = '<i class="fa-solid fa-sun" style="color:orange;"></i>';
        

    } else {
        button.innerHTML = '<i class="fa-solid fa-moon"></i>';
    }
        
    }
)
const menuBtn = document.getElementById("menu-btn");
const nav = document.querySelector("#header nav");
const year = document.getElementById("year");

if (year) {
    year.textContent = new Date().getFullYear();
}

menuBtn.addEventListener("click", function () {
    nav.classList.toggle("active");
    if (nav.classList.contains("active")) {
        menuBtn.innerHTML = '<i class="fa-solid fa-xmark"></i>';
    } else {
        menuBtn.innerHTML = '<i class="fa-solid fa-bars"></i>';
    }
});

nav.querySelectorAll("a").forEach(function (link) {
    link.addEventListener("click", function () {
        nav.classList.remove("active");
        menuBtn.innerHTML = '<i class="fa-solid fa-bars"></i>';
    });
});
// Remove feedback status from URL after displaying the message
const url = new URL(window.location.href);

if (url.searchParams.has("status")) {
    url.searchParams.delete("status");

    window.history.replaceState({}, document.title, url.pathname + url.hash);
}