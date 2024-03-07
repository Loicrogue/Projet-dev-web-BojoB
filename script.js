function optionSelectionnee(id){
    let menu = document.getElementsByClassName("menu")[id];
    if (menu.style.display == "inline"){
        menu.style.display = "none";
    }
    else{
        menu.style.display = "inline";
    }

}

function toggleMenu() {
    var menu = document.getElementById("menu");
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
  }
  

  