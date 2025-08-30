<!DOCTYPE html> <html> <head> <title>Retour d’un prêt</title> </head> <body> <h1>Enregistrer un retour</h1>
<form method="POST" action="{{ route('prets.update', $pret->idPret) }}">
    @csrf
    @method('PUT')

    <label>Date retour :</label><br>
    <input type="date" name="date_retour" value="{{ $pret->date_retour }}"><br><br>

    <button type="submit">✅ Valider le retour</button>
</form>

<br>
<a href="{{ route('prets.index') }}">⬅ Retour à la liste</a>

</body> </html>