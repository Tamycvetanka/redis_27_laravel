<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewShipmentRequest;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ShipmentController extends Controller
{
    public function index()
    {
        $shipments = Cache::store('redis')->remember(
            'unassigned_shipments',
            600,
            function () {
                return Shipment::where(
                    'status',
                    Shipment::STATUS_UNASSIGNED
                )->get();
            }
        );

        return view('shipments.index', [
            'shipments' => $shipments
        ]);
    }

    public function create()
    {
        return view('shipments.create', [
            'users' => User::all()
        ]);
    }

    public function store(NewShipmentRequest $request)
    {
        Shipment::create($request->validated());

        Cache::store('redis')->forget('unassigned_shipments');

        return redirect()->route('shipments.index');
    }

    public function show(Shipment $shipment)
    {
        return view('shipments.show', [
            'shipment' => $shipment
        ]);
    }

    public function edit(Shipment $shipment)
    {
    }

    public function update(Request $request, Shipment $shipment)
    {
    }

    public function destroy(Shipment $shipment)
    {
    }
}