@extends('layout')

@section('content')

<style>
    body {
        background: #f4f6f8;
        font-family: Arial, sans-serif;
        color: #263238;
        margin: 0;
    }

    .shipments-container {
        max-width: 1000px;
        margin: 40px auto;
        padding: 20px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .create-button {
        background: #16a34a;
        color: white;
        padding: 12px 20px;
        border-radius: 6px;
        text-decoration: none;
    }

    .shipment-card {
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.06);
    }

    .shipment-card h2 {
        margin-top: 0;
        color: #172554;
    }

    .shipment-card p {
        line-height: 1.6;
        margin: 10px 0;
    }

    .status {
        padding: 5px 12px;
        border-radius: 5px;
        font-size: 13px;
        font-weight: bold;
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

    .user-id {
        color: #64748b;
        font-size: 14px;
    }

    .details-button {
        display: inline-block;
        background: #172554;
        color: white;
        padding: 10px 18px;
        border-radius: 6px;
        text-decoration: none;
        margin-top: 15px;
        transition: 0.2s;
    }

    .details-button:hover {
        background: #2563eb;
    }
</style>

<div class="shipments-container">

    <div class="page-header">

        <h1>Shipments</h1>

        <a href="{{ route('shipments.create') }}"
           class="create-button">
            + Create Shipment
        </a>

    </div>

    @foreach($shipments as $shipment)

        <div class="shipment-card">

            <h2>{{ $shipment->title }}</h2>

            <p>
                <strong>From:</strong>
                {{ $shipment->from_city }},
                {{ $shipment->from_country }}
            </p>

            <p>
                <strong>To:</strong>
                {{ $shipment->to_city }},
                {{ $shipment->to_country }}
            </p>

            <p>
                <strong>Price:</strong>
                {{ number_format($shipment->price, 2) }}
            </p>

            <p>
                <strong>Status:</strong>

                <span class="status {{ $shipment->status }}">
                    {{ ucfirst(str_replace('_', ' ', $shipment->status)) }}
                </span>
            </p>

            <p>
                <strong>Details:</strong>
                {{ $shipment->details }}
            </p>

            <hr>

            <p class="user-id">
                Posted by User ID: {{ $shipment->user_id }}
            </p>

            <p class="user-id">
                Created at: {{ $shipment->created_at }}
            </p>

            <a href="{{ route('shipments.show', $shipment->id) }}"
               class="details-button">
                View Details &rarr;
            </a>

        </div>

    @endforeach

</div>

@endsection