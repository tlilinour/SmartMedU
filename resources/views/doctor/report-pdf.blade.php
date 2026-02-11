<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport Médical - {{ $consultation->student->name }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #0d6efd;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #0d6efd;
            margin: 0;
            font-size: 28px;
        }
        .header .subtitle {
            color: #666;
            font-size: 16px;
            margin-top: 5px;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            background: #f8f9fa;
            padding: 10px 15px;
            border-left: 4px solid #0d6efd;
            margin-bottom: 15px;
            font-weight: bold;
            color: #0d6efd;
        }
        .patient-info, .doctor-info {
            width: 48%;
            display: inline-block;
            vertical-align: top;
        }
        .patient-info {
            margin-right: 4%;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }
        .info-item {
            margin-bottom: 8px;
        }
        .info-label {
            font-weight: bold;
            color: #555;
            display: inline-block;
            width: 120px;
        }
        .content-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            border-left: 3px solid #0d6efd;
            margin-bottom: 15px;
        }
        .signature-area {
            margin-top: 50px;
            border-top: 1px solid #ccc;
            padding-top: 20px;
        }
        .signature {
            width: 45%;
            display: inline-block;
            text-align: center;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
        .watermark {
            position: fixed;
            bottom: 30%;
            left: 25%;
            font-size: 80px;
            color: rgba(13, 110, 253, 0.1);
            transform: rotate(-45deg);
            z-index: -1;
        }
        @page {
            margin: 20mm;
        }
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Filigrane -->
    <div class="watermark">SMARTMEDU</div>

    <!-- En-tête -->
    <div class="header">
        <h1>RAPPORT MÉDICAL</h1>
        <div class="subtitle">SmartMedU - Centre Médical Universitaire</div>
        <div class="subtitle">Document confidentiel - Usage médical uniquement</div>
    </div>

    <!-- Informations patient et médecin -->
    <div class="section">
        <div class="patient-info">
            <div class="section-title">INFORMATIONS PATIENT</div>
            <div class="info-item"><span class="info-label">Nom :</span> {{ $consultation->student->name }}</div>
            <div class="info-item"><span class="info-label">Statut :</span> Étudiant</div>
            <div class="info-item"><span class="info-label">Email :</span> {{ $consultation->student->email }}</div>
        </div>
        <div class="doctor-info">
            <div class="section-title">INFORMATIONS MÉDECIN</div>
            <div class="info-item"><span class="info-label">Nom :</span> Dr. {{ Auth::user()->name }}</div>
            <div class="info-item"><span class="info-label">Spécialité :</span> {{ Auth::user()->specialty }}</div>
            <div class="info-item"><span class="info-label">N° Licence :</span> {{ Auth::user()->medical_license }}</div>
        </div>
    </div>

    <!-- Détails de la consultation -->
    <div class="section">
        <div class="section-title">DÉTAILS DE LA CONSULTATION</div>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Date :</span> 
                {{ \Carbon\Carbon::parse($consultation->consultation_date)->format('d/m/Y') }}
            </div>
            <div class="info-item">
                <span class="info-label">Heure :</span> 
                {{ $consultation->consultation_time }}
            </div>
            <div class="info-item">
                <span class="info-label">Statut :</span> 
                <strong>{{ ucfirst($consultation->status) }}</strong>
            </div>
        </div>
    </div>

    <!-- Motif de consultation -->
    @if($consultation->reason)
    <div class="section">
        <div class="section-title">MOTIF DE CONSULTATION</div>
        <div class="content-box">
            {{ $consultation->reason }}
        </div>
    </div>
    @endif

    <!-- Diagnostic -->
    @if($consultation->diagnosis)
    <div class="section">
        <div class="section-title">DIAGNOSTIC</div>
        <div class="content-box">
            {{ $consultation->diagnosis }}
        </div>
    </div>
    @endif

    <!-- Traitement prescrit -->
    @if($consultation->treatment)
    <div class="section">
        <div class="section-title">TRAITEMENT PRESCRIT</div>
        <div class="content-box">
            {{ $consultation->treatment }}
        </div>
    </div>
    @endif

    <!-- Prescription médicale -->
    @if($consultation->prescription)
    <div class="section">
        <div class="section-title">PRESCRIPTION MÉDICALE</div>
        <div class="content-box">
            {{ $consultation->prescription }}
        </div>
    </div>
    @endif

    <!-- Notes supplémentaires -->
    @if($consultation->notes)
    <div class="section">
        <div class="section-title">NOTES MÉDICALES</div>
        <div class="content-box">
            {{ $consultation->notes }}
        </div>
    </div>
    @endif

    <!-- Recommandations -->
    <div class="section">
        <div class="section-title">RECOMMANDATIONS GÉNÉRALES</div>
        <div class="content-box">
            <ul>
                <li>Respecter scrupuleusement le traitement prescrit</li>
                <li>Consulter à nouveau en cas d'aggravation des symptômes</li>
                <li>Maintenir une hygiène de vie équilibrée</li>
                <li>Respecter les dates de contrôle si nécessaire</li>
            </ul>
        </div>
    </div>

    <!-- Signatures -->
    <div class="signature-area">
        <div class="signature">
            <div style="margin-bottom: 40px;">Fait à : ____________________</div>
            <div>Le : {{ now()->format('d/m/Y') }}</div>
            <div style="margin-top: 50px;">
                <strong>Dr. {{ Auth::user()->name }}</strong><br>
                Médecin traitant<br>
                N° Licence: {{ Auth::user()->medical_license }}
            </div>
        </div>
        <div class="signature">
            <div style="margin-bottom: 40px;">Cachet et signature :</div>
            <div style="margin-top: 90px;">
                <strong>{{ $consultation->student->name }}</strong><br>
                Patient
            </div>
        </div>
    </div>

    <!-- Pied de page -->
    <div class="footer">
        <p>SmartMedU - Centre Médical Universitaire</p>
        <p>Email : contact@smartmedu.tn | Ce document est confidentiel et protégé par le secret médical</p>
        <p>Généré le : {{ now()->format('d/m/Y à H:i') }}</p>
    </div>

    <!-- Bouton d'impression (visible seulement à l'écran) -->
    <div class="no-print" style="position: fixed; top: 20px; right: 20px;">
        <button onclick="window.print()" style="
            background: #0d6efd;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        ">
            <i class="fas fa-print"></i> Imprimer le rapport
        </button>
        <button onclick="window.close()" style="
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin-left: 10px;
        ">
            <i class="fas fa-times"></i> Fermer
        </button>
    </div>

    <script>
        // Impression automatique optionnelle
        window.onload = function() {
            // Décommenter la ligne suivante pour l'impression automatique
            // window.print();
        };

        // Fermer la fenêtre après impression
        window.onafterprint = function() {
            // Décommenter pour fermer automatiquement après impression
            // window.close();
        };
    </script>
</body>
</html>