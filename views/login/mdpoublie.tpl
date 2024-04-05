{extends file="views/templates/login.tpl"}

{block name="title"}Se connecter{/block}
{block name="content"}

    <body>
        <form action="bojob.fr/api/connexion" method="post">
            <h2>Oups, on dirait que quelqu'un a oublié son mot de passe ! 
            Pas de souci, ça arrive aux meilleurs d'entre nous.</h2>
            <p>Veuillez contacter votre référent afin de pouvoir modifier votre mot de passe.</p>
        </form>


    </body>
{/block}