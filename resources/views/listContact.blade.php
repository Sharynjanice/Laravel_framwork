<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Contacts</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .table th, .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .table th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #555;
        }
        .table tr:hover {
            background-color: #f5f5f5;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
        }
        .badge-success {
            background-color: #d4edda;
            color: #155724;
        }
        .no-contacts {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 40px;
        }
        .btn {
            display: inline-block;
            padding: 8px 16px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📋 Liste des Contacts Reçus</h1>
       
        <a href="{{ route('contact') }}" class="btn">← Retour au formulaire</a>
       
        @if($contacts && $contacts->count() > 0)
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Date de réception</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contacts as $contact)
                    <tr>
                        <td>{{ $contact->id ?? 'N/A' }}</td>
                        <td><strong>{{ $contact->nom ?? 'Nom non défini' }}</strong></td>
                        <td>
                            @if($contact->email)
                                <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                            @else
                                Email non défini
                            @endif
                        </td>
                        <td>
                            @if($contact->message)
                                {{ Str::limit($contact->message, 50) }}
                                @if(strlen($contact->message) > 50)
                                    <small><em>...</em></small>
                                @endif
                            @else
                                Message non défini
                            @endif
                        </td>
                        <td>
                            {{ $contact->created_at ? $contact->created_at->format('d/m/Y H:i') : 'Non défini' }}
                        </td>
                        <td>
                            <span class="badge badge-success">Nouveau</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
           
            <div style="margin-top: 20px; text-align: center;">
                <p><strong>Total des contacts :</strong> {{ $contacts->count() }}</p>
            </div>
        @else
            <div class="no-contacts">
                <h3>Aucun contact reçu</h3>
                <p>Il n'y a encore aucun message de contact dans la base de données.</p>
            </div>
        @endif
    </div>
</body>
</html>