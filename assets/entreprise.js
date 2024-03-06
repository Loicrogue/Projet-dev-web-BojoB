
function AddStars(note, id){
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


for (i=2; i<5; i++) {
    AddStars(3, i)
}