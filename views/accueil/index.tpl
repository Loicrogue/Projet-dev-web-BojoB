{extends file="views/templates/nav_foot.tpl"}

{block name="css"}accueil{/block}

{block name="script"}accueil{/block}


{block name="title"}Accueil{/block}
{block name="content"}

    <section class="header">
        <h1>Accueil</h1>
        <h2>Bonjour et bienvenue sur notre site</h2>
        <p>Ici vous pourrez chercher une entreprise, chercher des offres de stages, rechercher et créer un compte ou
            encore mettre en favori les offres de stages qui vous auront intéresser pour pouvoir ensuite les mettres
            en favori afin de postuler par la suite.</p>
    </section>


    <!-- debut du test -->



    <div class="popup" id="popup">
        <div class="popup__inner">
            <header class="popup__header">
                <kbd>esc</kbd><a href="#" id="popup__close" class="popup__close"></a>
            </header>
            <!--

-->
            <section>

                <h2 class="profile__name">Bart Veneman</h2>

            </section>
        </div><!-- /popup__inner -->
    </div><!-- /popup -->

    <!-- fin du test -->

    </header>

    </article>

    <main>
        <article class="article-accueil">
            <header class="article-title"> Top 3 Entreprise </header>



            <div class="article-content">
                <div class="article-logo" id="img-entreprise0"> </div>
                <div class="article-nom-entreprise" id="nom-entreprise1"> feur</div>

                <div id="stars1" class="article-ajust-star"></div>
            </div>

            <div class="article-content">
                <div class="article-logo" id="img-entreprise1"> </div>
                <div class="article-nom-entreprise" id="nom-entreprise2"> feur</div>

                <div id="stars2" class="article-ajust-star"></div>
            </div>

            <div class="article-content">
                <div class="article-logo" id="img-entreprise2"> </div>
                <div class="article-nom-entreprise" id="nom-entreprise3"> feur</div>

                <div id="stars3" class="article-ajust-star"></div>
            </div>
        </article>


        <article class="article-accueil">
            <header class="article-title"> Top 3 Offres </header>

            <div class="article-content">
                <section>
                    <header class="article-offre">
                        <h4 id="nom-offre1">Intitulé</h4>
                    </header>
                    <p class="article-text" id="entreprise1">Nom de l'entreprise</p>
            </section>
        </div>

        <div class="article-content">
            <section>
                <header class="article-offre">
                    <h4 id="nom-offre2">Intitulé</h4>
                </header>
                <p class="article-text" id="entreprise2">Nom de l'entreprise</p>
                </section>
            </div>

            <div class="article-content">
                <section>
                    <header class="article-offre">
                        <h4 id="nom-offre3">Intitulé</h4>
                    </header>
                    <p class="article-text" id="entreprise3">Nom de l'entreprise</p>
                </section>
            </div>
        </article>
    </main>
{/block}