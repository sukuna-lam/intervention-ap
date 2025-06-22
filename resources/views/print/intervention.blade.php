<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Impression Fiche Intervention</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        h1 { color: #333; }
        .section { margin-bottom: 15px; }
        .label { font-weight: bold; }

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

        @media print {
            button { display: none; }
        }
    </style>
</head>
<body>
    <button onclick="window.print()">Imprimer</button>

    <h1>Fiche Intervention #{{ $intervention->numero_fiche }}</h1>

    <div class="section"><span class="label">Date :</span> {{ $intervention->date }}</div>
    <div class="section"><span class="label">Type de problème :</span> {{ implode(', ', (array) $intervention->type_probleme) }}</div>
    <div class="section"><span class="label">Description :</span> {{ $intervention->description_probleme }}</div>
    <div class="section"><span class="label">Actions réalisées :</span> {{ $intervention->actions_realisees }}</div>
    <div class="section"><span class="label">Résolu :</span> {{ $intervention->probleme_resolu ? 'Oui' : 'Non' }}</div>
    <div class="section"><span class="label">Commentaire :</span> {{ $intervention->commentaire }}</div>
    <div class="section"><span class="label">Autres intervenants :</span> {{ $intervention->autres_intervenants }}</div>
    <div class="section"><span class="label">Intervenant :</span> {{ $intervention->intervenant->name ?? '-' }}</div>
    <div class="section"><span class="label">Demandeur :</span> {{ $intervention->demandeur->nom ?? '-' }}</div>

    <div class="signature-section">
        <div class="signature-box">
            <p>Signature de l'intervenant</p>
           
        </div>
        <div class="signature-box">
            <p>Signature du demandeur</p>
            
        </div>
    </div>
</body>
</html>
