<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Fiche Intervention PDF</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        h1 {
            font-size: 18px;
            text-align: center;
        }
        .section {
            margin-bottom: 10px;
        }
        .label {
            font-weight: bold;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .table td, .table th {
            border: 1px solid #000;
            padding: 5px;
        }
         .signature-section {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }

        .signature-box {
            width: 45%;
            text-align: center;
        }

        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #000;
            width: 80%;
            margin-left: auto;
            margin-right: auto;
        }
        
        .signature-label {
            margin-top: 10px;
            font-weight: bold;
        }

        @media pdf {
            button { display: none; }
        }
    </style>
</head>
<body>
    <h1>Fiche d’intervention #{{ $intervention->numero_fiche }}</h1>

    <table class="table">
        <tr>
            <th>Date</th>
            <td>{{ $intervention->date }}</td>
        </tr>
        <tr>
            <th>Type de problème</th>
            <td>{{ implode(', ', (array) $intervention->type_probleme) }}</td>
        </tr>
        <tr>
            <th>Description</th>
            <td>{{ $intervention->description_probleme }}</td>
        </tr>
        <tr>
            <th>Actions réalisées</th>
            <td>{{ $intervention->actions_realisees }}</td>
        </tr>
        <tr>
            <th>Résolu</th>
            <td>{{ $intervention->probleme_resolu ? 'Oui' : 'Non' }}</td>
        </tr>
        <tr>
            <th>Commentaire</th>
            <td>{{ $intervention->commentaire }}</td>
        </tr>
        <tr>
            <th>Intervenant</th>
            <td>{{ $intervention->intervenant->name ?? '-' }}</td>
        </tr>
         <tr>
            <th>Autres intervenants</th>
            <td>{{ $intervention->autres_intervenants }}</td>
        </tr>
        <tr>
            <th>Demandeur</th>
            <td>{{ $intervention->demandeur->nom ?? '-' }}</td>
        </tr>
    </table>

     <table style="width: 100%; margin-top: 50px;">
    <tr>
        <td style="width: 50%; text-align: center;">
            <p>Signature de l'intervenant</p>
           
        </td>
        <td style="width: 50%; text-align: center;">
            <p>Signature du demandeur</p>
         
        </td>
    </tr>
</table>

</body>
</html>
