<?php
/* Smarty version 4.5.1, created on 2024-03-26 15:51:42
  from 'C:\www\Projet-dev-web\views\templates\login.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.1',
  'unifunc' => 'content_6602e0fece8ee9_78256538',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3a8bb3464b3de06b4e2789d00b9d243f73c62c64' => 
    array (
      0 => 'C:\\www\\Projet-dev-web\\views\\templates\\login.tpl',
      1 => 1711462806,
      2 => 'file',
    ),
  ),
  'cache_lifetime' => 1,
),true)) {
function content_6602e0fece8ee9_78256538 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <link rel="stylesheet" href="/assets/login.css">
    <title>Bojob.fr - Login</title>
    <script src="/assets/login.js" defer></script>

</head>

<body>
       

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
</body>

</html><?php }
}
