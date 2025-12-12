<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Acte de Décès</title>
    <style>
        body { 
            font-family: 'Times New Roman', serif; 
            margin: 40px; 
            line-height: 1.6;
        }
        .header { 
            text-align: center; 
            border-bottom: 3px solid #000; 
            padding-bottom: 20px; 
            margin-bottom: 30px;
        }
        .title { 
            font-size: 24px; 
            font-weight: bold; 
            text-transform: uppercase; 
            margin-bottom: 10px;
        }
        .subtitle { 
            font-size: 16px; 
            margin-bottom: 5px;
        }
        .content { 
            margin: 30px 0; 
            text-align: justify;
        }
        .official-info { 
            margin-top: 50px; 
            text-align: center;
        }
        .signature { 
            margin-top: 80px; 
            text-align: center;
        }
        .footer { 
            margin-top: 50px; 
            font-size: 12px; 
            text-align: center;
            border-top: 1px solid #ccc; 
            padding-top: 20px;
        }
        .stamp {
            border: 2px solid #000;
            width: 120px;
            height: 120px;
            margin: 20px auto;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">République du Tchad</div>
        <div class="subtitle">Unité - Travail - Progrès</div>
        <div class="subtitle">Ministère de l'Administration Territorale</div>
        <div class="subtitle">Direction Générale de l'État Civil</div>
        <br>
        <div class="title">ACTE DE DÉCÈS</div>
    </div>

    <div class="content">
        <p><strong>Numéro officiel :</strong> {{ $numero_officiel }}</p>
        <p><strong>Référence de l'acte :</strong> {{ $data['reference_acte'] }}</pOBLIGATORY></p>
        
        <p>Nous, soussigné, <strong>{{ $data['officier_etat_civil'] }}</strong>, Officier de l'État Civil du Centre de {{ $data['centre_etat_civil'] }}, certifions par la présente que :</p>
        
        <p><strong>Le défunt :</strong></p>
        <ul>
            <li><strong>Nom :</strong> {{ $data['nom_defunt'] }}</li>
            <li><strong>Prénoms :</strong> {{ $data['prenoms_defunt'] }}</li>
            <li><strong>Date de naissance :</strong> {{ \Carbon\Carbon::parse($data['date_naissance_defunt'])->format('d/m/Y') }}</li>
            <li><strong>Lieu de naissance :</strong> {{ $data['lieu_naissance_defunt'] }}</li>
            <li><strong>Âge au décès :</strong> {{ $data['age_defunt'] }} ans</li>
            <li><strong>Nationalité :</strong> {{ $data['nationalite_defunt'] }}</li>
            <li><strong>Profession :</strong> {{ $data['profession_defunt'] }}</li>
            <li><strong>Domicile :</strong> {{ $data['domicile_defunt'] }}</li>
        </ul>
        
        <p><strong>Décès survenu le :</strong> {{ \Carbon\Carbon::parse($data['date_deces'])->format('d/m/Y') }}
        @if(isset($data['heure_deces'])) à {{ $data['heure_deces'] }} @endif</p>
        <p><strong>Lieu du décès :</strong> {{ $data['lieu_deces'] }}</p>
        <p><strong>Cause du décès :</strong> {{ $data['cause_deces'] }}</p>
        
        <p><strong>Filiation :</strong></p>
        <ul>
            <li><strong>Père :</strong> {{ $data['nom_pere_defunt'] }} {{ $data['prenoms_pere_defunt'] }}</li>
            <li><strong>Mère :</strong> {{ $data['nom_mere_defunt'] }} {{ $data['prenoms_mere_defunt'] }}</li>
            @if(isset($data['nom_conjoint_defunt']))
            <li><strong>Conjoint :</strong> {{ $data['nom_conjoint_defunt'] }} {{ $data['prenoms_conjoint_defunt'] }}</li>
            @endif
        </ul>
        
        <p><strong>Déclaration faite par :</strong> {{ $data['declarant_nom'] }} {{ $data['declarant_prenoms'] }}, {{ $data['declarant_lien'] }} du défunt.</p>
    </div>

    <div class="official-info">
        <p><strong>Centre d'État Civil :</strong> {{ $data['centre_etat_civil'] }}</p>
        <p><strong>Date de délivrance :</strong> {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
        
        <div class="stamp">
            CACHET OFFICIEL<br>
            {{ $data['centre_etat_civil'] }}
        </div>
    </div>

    <div class="signature">
        <p>Fait à {{ $data['centre_etat_civil'] }}, le {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
        <br><br>
        <p>____________________________________</p>
        <p><strong>{{ $data['officier_etat_civil'] }}</strong></p>
        <p>Officier de l'État Civil</p>
    </div>

    <div class="footer">
        <p><strong>Cet acte est délivré pour servir et valoir ce que de droit.</strong></p>
        <p>Document officiel - Fait à N'Djaména, République du Tchad</p>
        <p><em>En vertu des dispositions du Code de l'État Civil tchadien</em></p>
    </div>
</body>
</html>
