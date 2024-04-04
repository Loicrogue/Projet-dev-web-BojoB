{extends file="views/templates/login.tpl"}

{block name="title"}Se connecter{/block}
{block name="content"}

<body>

    <form action="bojob.fr/api/connexion" method="post">
        <h2>Bienvenue sur Bojob,
            Connectez-vous afin de continuer.</h2>

        <input type="login" placeholder="Adresse e-mail">
        <input type="password" placeholder="Mot de passe">
        <a href="/password_help.html">Mot de passe oublié ?</a>
        <button>Se connecter</button>
    </form>

</body>
{/block}