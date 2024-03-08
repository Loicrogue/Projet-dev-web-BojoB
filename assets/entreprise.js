
function AddStars(note, id){     // ajout etoile
  const dest = document.getElementById("stars" + (id - 1));
  const template = document.createElement("div");
  if(note == 0){
    template.innerHTML = '<img src="images/empty_star.png" class="article-star"><img src="images/empty_star.png" class="article-star"><img src="images/empty_star.png" class="article-star"><img src="images/empty_star.png" class="article-star"><img src="images/empty_star.png" class="article-star">';
  }
  else if(note == 1){
    template.innerHTML = '<img src="images/star.png" class="article-star"><img src="images/empty_star.png" class="article-star"><img src="images/empty_star.png" class="article-star"><img src="images/empty_star.png" class="article-star"><img src="images/empty_star.png" class="article-star">';
  }
  else if(note == 2){
    template.innerHTML = '<img src="images/star.png" class="article-star"><img src="images/star.png" class="article-star"><img src="images/empty_star.png" class="article-star"><img src="images/empty_star.png" class="article-star"><img src="images/empty_star.png" class="article-star">';
  }
  else if(note == 3){
    template.innerHTML = '<img src="images/star.png" class="article-star"><img src="images/star.png" class="article-star"><img src="images/star.png" class="article-star"><img src="images/empty_star.png" class="article-star"><img src="images/empty_star.png" class="article-star">';
  }
  else if(note == 4){
    template.innerHTML = '<img src="images/star.png" class="article-star"><img src="images/star.png" class="article-star"><img src="images/star.png" class="article-star"><img src="images/star.png" class="article-star"><img src="images/empty_star.png" class="article-star">';
  }
  else if (note == 5){
    template.innerHTML = '<img src="images/star.png" class="article-star"><img src="images/star.png" class="article-star"><img src="images/star.png" class="article-star"><img src="images/star.png" class="article-star"><img src="images/star.png" class="article-star">';
  } 
  dest.appendChild(template);
}


for (i=2; i<5; i++) {  // appel add stars
    AddStars(3, i)
}

function optionSelectionnee(id){   // menu deroulant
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