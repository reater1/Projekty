<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cennik - KFwebsites</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<header>
    <h1>
        <a href="{{ url('/') }}" style="color: inherit; text-decoration: none;">🌐 MojaFirma</a>
    </h1>
    <nav>
        <a href="{{ url('/cennik') }}">Cennik</a>
        <a href="{{ url('/#o-nas') }}">O nas</a>
        <a href="{{ url('/#kontakt') }}">Kontakt</a>
    </nav>
</header>


<section id="cennik">
    <h3>Szczegółowy cennik</h3>

    <div class="wrapper">
        <div class="box">
            <h4>Paket Start</h4>
            <p class="price">500 zł</p>
            <ul>
                <li>✅ Strona wizytówka (do 3 podstron)</li>
                <li>✅ Hosting i domena na rok</li>
                <li>✅ Certyfikat SSL</li>
                <li>✅ Formularz kontaktowy</li>
            </ul>
        </div>

        <div class="box">
            <h4>Paket Biznes</h4>
            <p class="price">1200 zł</p>
            <ul>
                <li>✅ Strona firmowa (do 8 podstron)</li>
                <li>✅ Hosting i domena na rok</li>
                <li>✅ Certyfikat SSL</li>
                <li>✅ Integracja z social media</li>
                <li>✅ Podstawowe SEO</li>
            </ul>
        </div>

        <div class="box">
            <h4>Paket Premium</h4>
            <p class="price">2000 zł</p>
            <ul>
                <li>✅ Strona + blog</li>
                <li>✅ Nieograniczona liczba podstron</li>
                <li>✅ Pełna optymalizacja SEO</li>
                <li>✅ Integracja z Google Analytics</li>
                <li>✅ Indywidualny design</li>
            </ul>
        </div>
    </div>
</section>


<footer>
    <p>© {{ date('Y') }} KFwebsites | Strony WWW od 500 zł</p>
</footer>

</body>
</html>
