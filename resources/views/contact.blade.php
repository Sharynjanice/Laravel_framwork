<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Contact</title>
</head>
<body>
<h1>Page de contact</h1>
 
    {{-- Message de succès --}}
    @if(session('success'))
<p style="color: green;">{{ session('success') }}</p>
    @endif
 
    {{-- Affichage des erreurs --}}
    @if($errors->any())
<ul style="color: red;">
            @foreach($errors->all() as $error)
<li>{{ $error }}</li>
            @endforeach
</ul>
    @endif
 
    <form action="{{ route('contact.send') }}" method="post">
        @csrf
<label for="nom">Nom :</label>
<input type="text" name="nom" id="nom" value="{{ old('nom') }}"><br><br>
 
        <label for="email">Email :</label>
<input type="email" name="email" id="email" value="{{ old('email') }}"><br><br>
 
        <label for="message">Message :</label><br>
<textarea name="message" id="message">{{ old('message') }}</textarea><br><br>
 
        <button type="submit">Envoyer</button>
</form>
</body>
</html>