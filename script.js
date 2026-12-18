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