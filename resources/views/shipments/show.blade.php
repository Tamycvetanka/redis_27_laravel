@extends('layout')

@section('content')

<style>
    body {
        background: #f4f6f8;
        font-family: Arial, sans-serif;
        color: #263238;
        margin: 0;
    }

    .details-container {
        max-width: 850px;
        margin: 40px auto;
        padding: 20px;
    }

    .details-card {
        background: white;
        padding: 30px;
        border-radius: 12px;
        border: 1px solid #e0e0e0;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.06);
    }

    .details-card h1 {
        color: #172554;
        margin-top: 15px;
    }

    .shipment-id {
        color: #64748b;
        font-size: 14px;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin: 25px 0;
    }

    .detail-box {
        background: #f8fafc;
        padding: 20px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .detail-box strong {
        display: block;
        margin-bottom: 10px;
        color: #64748b;
    }

    .status {
        display: inline-block;
        padding: 7px 14px;
        border-radius: 5px;
        font-weight: bold;
        font-size: 14px;
    }

    .in_progress {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .unassigned {
        background: #fef3c7;
        color: #92400e;
    }

    .completed {
        background: #dcfce7;
        color: #166534;
    }

    .problem {
        background: #fee2e2;
        color: #991b1b;
    }

    .description {
        line-height: 1.8;
        padding: 20px;
        background: #f8fafc;
        border-radius: 8px;
    }

    .back-button {
        display: inline-block;
        background: #172554;
        color: white;
        padding: 12px 20px;
        border-radius: 6px;
        text-decoration: none;
        margin-bottom: 20px;
    }

    .timestamps {
        color: #64748b;
        font-size: 14px;
        margin-top: 25px;
    }
</style>

<div class="details-container">

    <a href="{{ route('shipments.index') }}" class="back-button">
        &larr; Back to Shipments
    </a>

    <div class="details-card">

        <span class="shipment-id">
            Shipment #{{ $shipment->id }}
        </span>

        <h1>{{ $shipment->title }}</h1>

        <span class="status {{ $shipment->status }}">
            {{ ucfirst(str_replace('_', ' ', $shipment->status)) }}
        </span>

        <div class="details-grid">

            <div class="detail-box">
                <strong>From</strong>
                {{ $shipment->from_city }},
                {{ $shipment->from_country }}
            </div>

            <div class="detail-box">
                <strong>To</strong>
                {{ $shipment->to_city }},
                {{ $shipment->to_country }}
            </div>

            <div class="detail-box">
                <strong>Price</strong>
                {{ number_format($shipment->price, 2) }}
            </div>

            <div class="detail-box">
                <strong>User ID</strong>
                {{ $shipment->user_id }}
            </div>

        </div>

        <h3>Shipment Details</h3>

        <div class="description">
            {{ $shipment->details }}
        </div>

        <div class="timestamps">
            <p>Created at: {{ $shipment->created_at }}</p>
            <p>Updated at: {{ $shipment->updated_at }}</p>
        </div>

    </div>

</div>

@endsection