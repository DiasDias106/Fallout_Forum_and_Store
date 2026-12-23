<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: loginesignin.php");
    exit;
}
?>
<!doctype html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css">
    <link rel="icon" href="imagens/FoS_bottle_cap.ico" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="stylesheet" href="css/estilos2.css">
    <link rel="stylesheet" href="css/estilos4.css">
    <link href="https://fonts.googleapis.com/css2?family=Atomic+Age&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
    <title>WastelandNews</title>
</head>
<body>
<header class="header" id="header">
    <nav class="nav container">
        <a href="index.html" class="nav_logo"><img src="imagens/wasteland_news_logo2.png" style="height: 50px"></a>

        <div class="nav__menu" id="nav-menu">
            <ul class="nav__list">
                <li class="nav__item">
                    <a href="index.html" class="nav__link">
                        <i class="ri-arrow-right-up-line"></i>
                        <span>Home</span>
                    </a>
                </li>

                <li class="nav__item">
                    <a href="sobre.html" class="nav__link">
                        <i class="ri-arrow-right-up-line"></i>
                        <span>jogos</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="fallout_76.html">Fallout 76</a></li>
                        <li><a href="fallout_4.html">Fallout 4</a></li>
                        <li><a href="fallout_3.html">Fallout 3</a></li>
                        <li><a href="fallout_nv.html">Fallout New Vegas</a></li>
                        <li><a href="falloutshelter.html">Fallout Shelter</a></li>
                        <li><a href="fallouttactics.html">Fallout Tactics</a></li>
                        <li><a href="fallout_2.html">Fallout 2</a></li>
                        <li><a href="fallout_1.html">Fallout 1</a></li>
                    </ul>
                </li>

                <li class="nav__item dropdown">
                    <a href="hub_aplicacoes.html" class="nav__link">
                        <i class="ri-arrow-right-up-line"></i>
                        <span>Apps</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="adivinhanum.php">Adivinha numero</a></li>
                        <li><a href="calculadora.html">Calculadora</a></li>
                        <li><a href="conversormoedas.php">Converosor Moedas</a></li>
                        <li><a href="contador_final.php">Contador Final</a></li>
                        <li><a href="jogoforca.php">Hangman</a></li>
                        <li><a href="jogodosdados.php">Dice Game</a></li>
                        <li><a href="php/maquinadoselos.php">Seal Machine</a></li>
                        <li><a href="Descarregaveis.html">Descarregaveis</a> </li>
                        <li><a href="pesquisa_personagem.php">Information Center</a> </li>
                    </ul>
                </li>

                <li class="nav__item">
                    <a href="loading_page2.html" class="nav__link">
                        <i class="ri-arrow-right-up-line"></i>
                        <span>Outros</span>
                    </a>
                </li>

                <li class="nav__item">
                    <a href="contactos.html" class="nav__link">
                        <i class="ri-arrow-right-up-line"></i>
                        <span>Contacts</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="loginesignin.php">Login</a></li>
                        <li><a href="loginesignin.php">Sign in</a></li>
                        <li><a href="queixas.php">Queixas</a></li>
                        <li><a href="localizacao.html">Location</a></li>
                        <li><a href="contactos.html">Contacts</a></li>
                        <li><a href="Descarregaveis.html">Descarregaveis</a></li>
                    </ul>
                </li>
            </ul>

            <div class="nav__close" id="nav-close">
                <i class="ri-close-large-line"></i>
            </div>

            <div class="nav__social">
                <a href="hub_leaderboard.html" target="_blank" class="nav__social-link">
                    <i class="ri-trophy-fill"></i>
                </a>
                <a href="loginesignin.php" target="_blank" class="nav__social-link">
                    <i class="fa-solid fa-user"></i>
                </a>
                <a href="hub_aplicacoes.html" target="_blank" class="nav__social-link">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </a>
                <a href="localizacao.html" target="_blank" class="nav__social-link">
                    <i class="fa-solid fa-location-dot"></i>
                </a>
            </div>
        </div>

        <div class="nav__toggle" id="nav-toggle" style="padding-right: 30px">
            <i class="ri-menu-line"></i>
        </div>
    </nav>
</header>
<section class="bdinheiro" style="color:#2b3035;">
    <div class="jogomoedas">
<fieldset class="configura1" style="text-align: center">
    <div class="container-fluid">
    <div class="row">
        <div class="col-xs-12 col-md-4"></div>
        <div class="col-xs-12 col-md-4">
            <legend style="padding-top: 10px;">Currency Converter</legend>
            <label style="padding-top: 10px">Insira quantia:</label>
            <input style="margin-top: 10px" class="form-control mosca" id="dinheiro" type="number" step="any">
            <label style="padding-top: 10px">Choose the currency to convert:</label><br>
    <select style="width: 150px;margin-top: 10px"  id="txtcambio">
        <option value="EUR">EUR</option>
        <option value="PTE">PTE</option>
        <option value="USD">USD</option>
        <option value="GBP">GBP</option>
        <option value="JPY">JPY</option>
        <option value="RUB">RUB</option>
        <option value="AON">AON</option>
        <option value="CAP">CAP</option>
    </select><br>
    <label style="padding-top: 10px" for="convertido">Conversion:</label>
    <input style="margin-top: 10px" class="form-control mosca" id="convertido" readonly>
    </div>
        <div class="col-xs-12 col-md-4"></div>
    </div>
    <div id="chaves">
        <div class="suplementos2">
            <button class="buttoncalc1" onclick="adicionar('7')">7</button>
            <button class="buttoncalc1" onclick="adicionar('8')">8</button>
            <button class="buttoncalc1" onclick="adicionar('9')">9</button>
        </div>
        <div class="suplementos2">
            <button class="buttoncalc1" onclick="adicionar('4')">4</button>
            <button class="buttoncalc1" onclick="adicionar('5')">5</button>
            <button class="buttoncalc1" onclick="adicionar('6')">6</button>
        </div>
        <div class="suplementos2">
            <button class="buttoncalc1" onclick="adicionar('1')">1</button>
            <button class="buttoncalc1" onclick="adicionar('2')">2</button>
            <button class="buttoncalc1" onclick="adicionar('3')">3</button>
        </div>
        <div class="suplementos2">
            <button class="buttoncalc1 muda"  onclick="adicionar('0')">0</button>
        </div>
    </div>
    <button class="buttoncalc1 muda"  onclick="converter()">Converter</button>
    </div>
</fieldset>
    </div>
    </div>

</section>
<footer>
    <div id="footer_content">
        <div id="footer_contacts">
            <img src="imagens/wasteland_news_logo2.png" style="width: 200px;height:auto">

            <div id="footer_social_media">
                <a href="#" class="footer-link" id="instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>
                <a href="#" class="footer-link" id="github">
                    <i class="fa-brands fa-github"></i>
                </a>
                <a href="#" class="footer-link" id="linkdin">
                    <i class="fa-brands fa-linkedin"></i>
                </a>
            </div>
        </div>
        <ul class="footer-list">
            <li>
                <h3>Forum</h3>
            </li>
            <li>
                <a href="sobre.html" class="footer-link">About</a>
            </li>
            <li>
                <a href="noticias.html" class="footer-link">News</a>
            </li>
            <li>
                <a href="hub_aplicacoes.html" class="footer-link">Apps</a>
            </li>
        </ul>
        <ul class="footer-list">
            <li>
                <h3>Loja</h3>
            </li>
            <li>
                <a href="jogos.php" class="footer-link">Games</a>
            </li>
            <li>
                <a href="outros.php" class="footer-link">Items</a>
            </li>
            <li>
                <a href="loja_index.html" class="footer-link">Destaques</a>
            </li>
        </ul>
        <div id="footer_subscribe">
            <h3>Subscribe</h3>
            <p>
                Enter your email to get notified about
                our news solutions
            </p>
            <form action="newsletter.php" method="post">
                <div id="input_group">
                    <label for="email"></label><input name="email" type="email" id="email">
                    <button  type="submit" name="enviar_newsletter">
                        <i class="fa-solid fa-envelope"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
    <div id="footer_copyright">
        &#169
        2024 all right reserved
    </div>
</footer>
<script src="bootstrap-5.3.3-dist/js/bootstrap.js"></script>
<script src="bootstrap-5.3.3-dist/js/bootstrap.bundle.js"></script>
<script src="bootstrap-5.3.3-dist/js/dinheiro.js"></script>
<script src="bootstrap-5.3.3-dist/js/nav.js"></script>

</body>
</html>