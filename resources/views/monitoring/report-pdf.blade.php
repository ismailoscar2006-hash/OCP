<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>AirSafi — Rapport</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11pt; color: #0f172a; }
        h1 { font-size: 16pt; color: #0d9488; margin-bottom: 0.5rem; }
        .muted { color: #64748b; font-size: 9pt; }
        .box { margin-bottom: 10px; padding: 8px 0; border-bottom: 1px solid #e2e8f0; }
        .label { font-weight: bold; color: #334155; }
    </style>
</head>
<body>
    <h1>AIRSAFI — Rapport environnemental</h1>
    <p class="muted">Généré le {{ now()->format('Y-m-d H:i') }}</p>

    <div class="box"><span class="label">Scénario :</span> {{ $decision['scenario'] }}</div>
    <div class="box"><span class="label">Risque :</span> {{ $decision['risk'] }}</div>
    <div class="box"><span class="label">Décision :</span> {{ $decision['decision'] }}</div>
    <div class="box"><span class="label">Explication :</span> {{ $decision['explanation'] }}</div>

    <h2 style="font-size:12pt;margin-top:16px;color:#0369a1;">Données capteurs &amp; météo</h2>
    <p><span class="label">Émission :</span> {{ $measurement?->value ?? 'N/A' }} {{ $measurement?->pollutant?->unit ?? '' }} @if($measurement?->pollutant) ({{ $measurement->pollutant->name }}) @endif</p>
    <p><span class="label">Date mesure :</span> {{ $measurement?->measured_at?->format('Y-m-d H:i') ?? 'N/A' }}</p>
    <p><span class="label">Vent (direction) :</span> {{ $weather?->wind_direction ?? 'N/A' }}</p>
    <p><span class="label">Vent (vitesse) :</span> {{ $weather?->wind_speed ?? 'N/A' }}</p>
    <p><span class="label">Pression :</span> {{ $weather?->pressure ?? 'N/A' }}</p>
    <p><span class="label">Enregistrement météo :</span> {{ $weather?->recorded_at?->format('Y-m-d H:i') ?? 'N/A' }}</p>
</body>
</html>
