function AddStars(note, id) {
  const dest = document.getElementById("stars" + (id));
  const template = document.createElement("div");
  if (note == 0) {
    template.innerHTML = '<img draggable="false" src="/images/icons/empty_star.png" class="article-star"  alt="empty_star"><img draggable="false" src="/images/icons/empty_star.png" class="article-star" alt="empty_star"><img draggable="false" src="/images/icons/empty_star.png" class="article-star" alt="empty_star"><img draggable="false" src="/images/icons/empty_star.png" class="article-star" alt="empty_star"><img draggable="false" src="/images/icons/empty_star.png" class="article-star" alt="empty_star">';
  }
  else if (note == 1) {
    template.innerHTML = '<img draggable="false" src="/images/icons/star.png" class="article-star" alt="full_star"><img draggable="false" src="/images/icons/empty_star.png" class="article-star" alt="empty_star"><img draggable="false" src="/images/icons/empty_star.png" class="article-star" alt="empty_star"><img draggable="false" src="/images/icons/empty_star.png" class="article-star" alt="empty_star"><img draggable="false" src="/images/icons/empty_star.png" class="article-star" alt="empty_star">';
  }
  else if (note == 2) {
    template.innerHTML = '<img draggable="false" src="/images/icons/star.png" class="article-star" alt="full_star"><img draggable="false" src="/images/icons/star.png" class="article-star" alt="full_star"><img draggable="false" src="/images/icons/empty_star.png" class="article-star" alt="empty_star"><img draggable="false" src="/images/icons/empty_star.png" class="article-star" alt="empty_star"><img draggable="false" src="/images/icons/empty_star.png" class="article-star" alt="empty_star">';
  }
  else if (note == 3) {
    template.innerHTML = '<img draggable="false" src="/images/icons/star.png" class="article-star" alt="full_star"><img draggable="false" src="/images/icons/star.png" class="article-star" alt="full_star"><img draggable="false" src="/images/icons/star.png" class="article-star" alt="full_star"><img draggable="false" src="/images/icons/empty_star.png" class="article-star" alt="empty_star"><img draggable="false" src="/images/icons/empty_star.png" class="article-star" alt="empty_star">';
  }
  else if (note == 4) {
    template.innerHTML = '<img draggable="false" src="/images/icons/star.png" class="article-star" alt="full_star"><img draggable="false" src="/images/icons/star.png" class="article-star" alt="full_star"><img draggable="false" src="/images/icons/star.png" class="article-star" alt="full_star"><img draggable="false" src="/images/icons/star.png" class="article-star" alt="full_star"><img draggable="false" src="/images/icons/empty_star.png" class="article-star" alt="empty_star">';
  }
  else if (note == 5) {
    template.innerHTML = '<img draggable="false" src="/images/icons/star.png" class="article-star" alt="full_star"><img draggable="false" src="/images/icons/star.png" class="article-star" alt="full_star"><img draggable="false" src="/images/icons/star.png" class="article-star" alt="full_star"><img draggable="false" src="/images/icons/star.png" class="article-star" alt="full_star"><img draggable="false" src="/images/icons/star.png" class="article-star" alt="full_star">';
  }

  dest.appendChild(template);
}


topEntreprise();
topOffres();

function topEntreprise() {
  try {
    const req = new XMLHttpRequest();
    req.open("GET", "/api/entreprises/stat");
    req.send();
    req.responseType = "json";

    req.onload = () => {
      if (req.readyState == 4 && req.status == 200) {

        let data = req.response;
        // console.log(data);

        //let element = data[0];
          //console.log(element["nom_entreprise"] + " = " + Math.floor(element["moyenne_note"]));

        AddStars(Math.floor(data[0]["moyenne_note"]), 1)
        AddStars(Math.floor(data[1]["moyenne_note"]), 2)
        AddStars(Math.floor(data[2]["moyenne_note"]), 3)

        
        
        let nom1 = document.getElementById("nom-entreprise1");
        let nom2 = document.getElementById("nom-entreprise2");
        let nom3 = document.getElementById("nom-entreprise3");
     

        for(let i = 0; i<3; i++){
          if(data[i]["chemin_logo"] != null)
            document.getElementById("img-entreprise"+i).style.backgroundImage = "url("+data[i]["chemin_logo"]+")";
          else
            document.getElementById("img-entreprise"+i).style.backgroundImage = "url('/images/logos/cesi.webp')";
        }

        

        nom1.innerHTML = data[0]["nom_entreprise"];
        nom2.innerHTML = data[1]["nom_entreprise"];
        nom3.innerHTML = data[2]["nom_entreprise"];

      } else {
        console.log(`Error: ${req.status}`);
      }
    };
  } catch (error) {
    console.log("test erreur");
  }
}


function topOffres() {
  try {
    const req = new XMLHttpRequest();
    req.open("GET", "/api/offres/stat");
    req.send();
    req.responseType = "json";

    req.onload = () => {
      if (req.readyState == 4 && req.status == 200) {

        let data = req.response;
        // console.log(data);

        
        let nom1 = document.getElementById("entreprise1");
        let nom2 = document.getElementById("entreprise2");
        let nom3 = document.getElementById("entreprise3");

        let offre1 = document.getElementById("nom-offre1");
        let offre2 = document.getElementById("nom-offre2");
        let offre3 = document.getElementById("nom-offre3");

        offre1.innerHTML = data[0]["nom_stage"];
        offre2.innerHTML = data[1]["nom_stage"];
        offre3.innerHTML = data[2]["nom_stage"];

        nom1.innerHTML = data[0]["nom_entreprise"];
        nom1.innerHTML = data[1]["nom_entreprise"];
        nom1.innerHTML = data[2]["nom_entreprise"];

      } else {
        console.log(`Error: ${req.status}`);
      }
    };
  } catch (error) {
    console.log("test erreur");
  }
}




// for (i = 1; i < 4; i++) {  // appel add stars
//   AddStars(4, i)
// }

function optionSelectionnee(id) {   // menu deroulant
  let menu = document.getElementsByClassName("menu")[id];
  if (menu.style.display == "inline") {
    menu.style.display = "none";
  }
  else {
    menu.style.display = "inline";
  }

}

document.getElementById("toggleButton").addEventListener("click", function(event) {
  event.preventDefault(); // Empêcher le rechargement de la page
  toggleMenu();
});

function toggleMenu() {
  var menu = document.getElementById("menu");
  menu.style.display = (menu.style.display === "block") ? "none" : "block";
}


// test pop up 





/*
$(document).ready(function () {
	var popup = $("#popup"),
		doc = $(document),
		showPopup = function (event) {
			popup.fadeIn(200);
			event.preventDefault();
		},
		hidePopup = function (event) {
			popup.hide();
			event.preventDefault();
		};

	doc.on("click", "#open-popup", showPopup);
	doc.on("click", ".popup__close", hidePopup);

	doc.keypress(function (event) {
		if (event.keyCode === 27) {
			// esc key
			hidePopup();
		}
	});
});*/