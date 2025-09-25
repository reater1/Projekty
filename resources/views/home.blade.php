<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moja Firma - Tworzymy strony internetowe</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<!-- Nawigacja -->
<header>
    <h1>
        <a href="{{ url('/') }}" style="color: inherit; text-decoration: none;">🌐 KFwebsites</a>
    </h1>
    <nav>
        <a href="#uslugi">Usługi</a>
        <a href="{{ url('/cennik') }}">Cennik</a>
        <a href="#kontakt">Kontakt</a>
    </nav>
</header>




<!-- Hero -->
<section id="hero">
    <h2>Nowoczesne strony internetowe dla Twojej firmy</h2>
    <p>Zbuduj z nami profesjonalną wizytówkę online i przyciągnij klientów 🚀</p>
    <a href="#kontakt">Zamów stronę</a>
</section>

<!-- Usługi -->
<section id="uslugi">
    <h3>Nasze usługi</h3>
    <div class="grid">
        <div class="card">
            <h4>🌍 Strony WWW</h4>
            <p>Projektujemy szybkie, responsywne strony internetowe dopasowane do Twojego biznesu.</p>
        </div>
        <div class="card">
            <h4>⚡ SEO</h4>
            <p>Optymalizujemy strony, aby Twoja firma była widoczna w Google.</p>
        </div>
    </div>
</section>


<!-- Cennik -->
<section id="cennik">
    <h3>Prosta i konkurencyjna oferta</h3>
    <div class="box">

        <!-- Tekst z obramowaniem -->
        <div class="offer-text">
            <p>Już od</p>
            <p class="price">500 zł</p>
            <p>w tym hosting i konfiguracja SSL 🔒</p>
            <p>Pełna strona internetowa w kilka dni!</p>
        </div>

        <!-- Przycisk -->
        <a href="{{ url('/cennik') }}" class="btn-offer">Sprawdź</a>
    </div>
</section>



<!-- O nas -->
<section id="portfolio">
    <h3>Nasze realizacje</h3>
    <div class="slider">
        <div class="slides">
            <img src="{{ asset('images/projekt1.png') }}" alt="Projekt 1">
            <img src="{{ asset('images/projekt2.png') }}" alt="Projekt 2">
            <img src="{{ asset('images/projekt3.png') }}" alt="Projekt 3">
            <img src="{{ asset('images/projekt4.png') }}" alt="Projekt 4">
            <img src="{{ asset('images/projekt5.png') }}" alt="Projekt 5">
            <img src="{{ asset('images/projekt6.png') }}" alt="Projekt 6">
            <img src="{{ asset('images/projekt7.png') }}" alt="Projekt 7">
            <img src="{{ asset('images/projekt8.png') }}" alt="Projekt 8">
            <img src="{{ asset('images/projekt9.png') }}" alt="Projekt 9">
            <img src="{{ asset('images/projekt10.png') }}" alt="Projekt 10">
            <img src="{{ asset('images/projekt11.png') }}" alt="Projekt 11">
            <img src="{{ asset('images/projekt12.png') }}" alt="Projekt 12">
        </div>
    </div>
</section>

<!-- skrypt slidera -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const slides = document.querySelector(".slides");
        const images = document.querySelectorAll(".slides img");
        let index = 0;
        const total = images.length;

        function showSlide(i) {
            slides.style.transform = `translateX(-${i * 100}%)`;
        }

        // start od 1 zdjęcia
        showSlide(index);

        // co 10 sekund zmień slajd
        setInterval(() => {
            index = (index + 1) % total; // wraca do 0 po ostatnim
            showSlide(index);
        }, 5000);
    });
</script>


<!-- Kontakt -->
<section id="kontakt">
    <h3>Skontaktuj się z nami</h3>
    <form method="POST" action="{{ route('kontakt.wyslij') }}">
        @csrf
        <input type="text" name="name" placeholder="Twoje imię" required>
        <input type="email" name="email" placeholder="Twój e-mail" required>
        <textarea name="message" placeholder="Wiadomość" rows="4" required></textarea>
        <button type="submit">Wyślij</button>
    </form>

    {{-- komunikaty --}}
    @if(session('success'))
    <div style="color:green;margin-top:10px">{{ session('success') }}</div>
    @endif
    @if($errors->any())
    <div style="color:red;margin-top:10px">{{ implode(', ', $errors->all()) }}</div>
    @endif
</section>

<!-- Stopka -->
<footer>
    <p>© {{ date('Y') }} KFwebsites</p>
</footer>

</body>
</html>
