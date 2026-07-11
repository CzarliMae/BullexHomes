const topbar = document.querySelector(".topbar");

window.addEventListener("scroll", function(){

    if(window.scrollY > 80){

        topbar.classList.add("hide");

    }else{

        topbar.classList.remove("hide");

    }

});