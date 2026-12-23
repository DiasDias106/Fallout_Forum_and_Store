<!DOCTYPE html>
<html lang="en">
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
    <style>

        .form-contai {
            margin-bottom: 100px;
            margin-top: 200px;
            background-color: rgba(0,0,0,0.9);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            justify-self: center;
            color: white;
        }

        .form-contai h1 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            text-align: center;
        }
        .form-groupe {
            margin-bottom: 15px;
        }

        .form-groupe label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-groupe input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1rem;
        }

        .form-groupe input:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }
        .form-groupe button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .form-groupe button:hover {
            background-color: #0056b3;
        }

        .form-groupe .error-message {
            color: #ff0000;
            font-size: 0.875rem;
            margin-top: 5px;
        }
    </style>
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
                        <li><a href="noticias.html">News</a></li>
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
<section class="m-form">
<div class="form-contai">
    <h1>Contact Us</h1>
    <form id="emailForm"  action="mail.php" method="POST">
        <div class="form-groupe">
            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" placeholder="Your email" required>
            <span class="error-message" id="emailError"></span>
        </div>
        <div class="form-groupe">
            <label for="email">To:</label>
            <input type="email" id="email" name="destino" placeholder="Destinatario" required>
            <span class="error-message" id="emailError"></span>
        </div>
        <div class="form-groupe">
            <label for="name">Subject:</label>
            <input type="text" id="name" name="assunto" placeholder="Subject">
        </div>
        <div class="form-groupe">
            <label for="message">Message:</label>
            <textarea id="message" name="message" placeholder="Your message" rows="5" style="width: 100%; border: 1px solid #ccc; border-radius: 4px; padding: 10px; font-size: 1rem;" required></textarea>
        </div>
        <div class="form-groupe">
            <button type="submit">Send</button>
        </div>
    </form>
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
</body>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const myCarousel = document.querySelector('#carosel1');
        const carousel = new bootstrap.Carousel(myCarousel);
        setInterval(() => {
            carousel.next();
        }, 6000);
    });
</script>
<script>
    const form = document.getElementById('emailForm');
    const emailInput = document.getElementById('email');
    const emailError = document.getElementById('emailError');

    form.addEventListener('submit', (event) => {
        if (!emailInput.value.includes('@')) {
            event.preventDefault();
            emailError.textContent = 'Please enter a valid email.';
        } else {
            emailError.textContent = '';
        }
    });
</script>
<script src="bootstrap-5.3.3-dist/js/bootstrap.js"></script>
<script src="bootstrap-5.3.3-dist/js/bootstrap.bundle.js"></script>
<script src="bootstrap-5.3.3-dist/js/nav.js"></script>
</html>