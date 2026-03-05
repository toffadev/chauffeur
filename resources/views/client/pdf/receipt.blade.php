<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; color: #1a1a2e; background: #fff; font-size: 13px; }

        .header { background: #1a1a2e; color: white; padding: 30px 40px; }
        .header h1 { font-size: 24px; margin-bottom: 4px; }
        .header .subtitle { color: #D4AF37; font-size: 13px; }

        .badge { display: inline-block; background: #D4AF37; color: #1a1a2e; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; margin-top: 8px; }

        .section { padding: 30px 40px; }
        .section-title { font-size: 15px; font-weight: bold; color: #D4AF37; border-bottom: 1px solid #D4AF37; padding-bottom: 6px; margin-bottom: 16px; text-transform: uppercase; letter-spacing: 1px; }

        .row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f0f0f0; }
        .row .label { color: #666; }
        .row .value { font-weight: 600; text-align: right; }

        .amount-box { background: #1a1a2e; color: white; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; }
        .amount-box .amount { font-size: 28px; font-weight: bold; color: #D4AF37; }

        .footer { padding: 20px 40px; text-align: center; color: #999; font-size: 11px; border-top: 1px solid #eee; }
    </style>
</head>
<body>

    <div class="header">
        <h1>{{ $reservation->driver->nom }}</h1>
        <p class="subtitle">Chauffeur Privé Premium</p>
        <div class="badge">REÇU DE PAIEMENT</div>
    </div>

    <div class="section">
        <div class="section-title">Informations client</div>
        <div class="row"><span class="label">Nom</span><span class="value">{{ $reservation->nom_client }}</span></div>
        <div class="row"><span class="label">Email</span><span class="value">{{ $reservation->email }}</span></div>
        <div class="row"><span class="label">Téléphone</span><span class="value">{{ $reservation->telephone }}</span></div>
    </div>

    <div class="section">
        <div class="section-title">Détails de la course</div>
        <div class="row">
            <span class="label">N° de réservation</span>
            <span class="value">#{{ str_pad($reservation->id, 6, '0', STR_PAD_LEFT) }}</span>
        </div>
        <div class="row">
            <span class="label">Date</span>
            <span class="value">{{ $reservation->availability->date->format('d/m/Y') }}</span>
        </div>
        <div class="row">
            <span class="label">Horaire</span>
            <span class="value">
                {{ \Carbon\Carbon::parse($reservation->availability->start_time)->format('H:i') }}
                –
                {{ \Carbon\Carbon::parse($reservation->availability->end_time)->format('H:i') }}
            </span>
        </div>
        <div class="row"><span class="label">Départ</span><span class="value">{{ $reservation->lieu_depart }}</span></div>
        <div class="row"><span class="label">Destination</span><span class="value">{{ $reservation->destination }}</span></div>
        @if($reservation->distance_km)
            <div class="row"><span class="label">Distance</span><span class="value">{{ $reservation->distance_km }} km</span></div>
        @endif
    </div>

    <div class="amount-box">
        <div>
            <div style="color: #ccc; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">Montant total</div>
            <div style="color: #666; font-size: 11px; margin-top: 2px;">
                Paiement {{ $reservation->payment?->status === 'succeeded' ? 'confirmé ✓' : 'en attente' }}
                via Stripe
            </div>
        </div>
        <div class="amount">{{ number_format($reservation->montant, 2) }} €</div>
    </div>

    <div class="footer">
        <p>Document généré le {{ now()->format('d/m/Y à H:i') }}</p>
        <p>{{ $reservation->driver->nom }} — Chauffeur Privé</p>
    </div>

</body>
</html>