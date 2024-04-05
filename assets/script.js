function optionSelectionnee(id){
    let menu = document.getElementsByClassName("menu")[id];
    if (menu.style.display == "inline"){
        menu.style.display = "none";
    }
    else{
        menu.style.display = "inline";
    }

}