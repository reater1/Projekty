<!doctype html>
<html lang="pl">
<head><meta charset="utf-8"><title>Kontakt</title></head>
<body>
<h1>Kontakt</h1>

@if(session('success'))
<div style="color:green">{{ session('success') }}</div>
@endif

<form method="POST" action="/kontakt">
    @csrf
    <div><input name="name" placeholder="Imię" required></div>
    <div><input name="email" type="email" placeholder="Email" required></div>
    <div><textarea name="message" placeholder="Wiadomość" required></textarea> </div>
    <div><button type="submit">Wyślij</button></div>
</form>
<a href="/">Powrót</a>
</body>
</html>
