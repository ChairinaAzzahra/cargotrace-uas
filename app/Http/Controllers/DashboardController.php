<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the operational overview dashboard.
     * Generates live aggregated stats from database (Slide 10 of brief).
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // Base query scoped to role
        $shipmentsQuery = Shipment::query();
        $exceptionsQuery = ShipmentException::query();

        if ($user->isCustomer()) {
            $shipmentsQuery->where('customer_id', $user->id);
            $exceptionsQuery->whereHas('shipment', function ($q) use ($user) {
                $q->where('customer_id', $user->id);
            });
        }

        $totalShipments = (clone $shipmentsQuery)->count();
        $inTransitCount = (clone $shipmentsQuery)->where('current_status', Shipment::STATUS_IN_TRANSIT)->count();
        $deliveredCount = (clone $shipmentsQuery)->where('current_status', Shipment::STATUS_DELIVERED)->count();
        $delayedCount = (clone $shipmentsQuery)->where('delay_status', 'DELAYED')->count();
        $openExceptionsCount = (clone $exceptionsQuery)->where('status', '!=', 'RESOLVED')->count();

        // Rates
        $onTimeRate = $totalShipments > 0 
            ? round((($totalShipments - $delayedCount) / $totalShipments) * 100, 1) 
            : 100;

        $exceptionRate = $totalShipments > 0
            ? round(($openExceptionsCount / $totalShipments) * 100, 1)
            : 0;

        $avgDelayHours = (clone $shipmentsQuery)->where('delay_status', 'DELAYED')->avg('delay_duration_hours') ?? 0;

        // Breakdown by status for Chart
        $statusCounts = (clone $shipmentsQuery)
            ->select('current_status', DB::raw('count(*) as total'))
            ->groupBy('current_status')
            ->pluck('total', 'current_status')
            ->toArray();

        $allStatuses = [
            Shipment::STATUS_CREATED => $statusCounts[Shipment::STATUS_CREATED] ?? 0,
            Shipment::STATUS_BOOKED => $statusCounts[Shipment::STATUS_BOOKED] ?? 0,
            Shipment::STATUS_PICKED_UP => $statusCounts[Shipment::STATUS_PICKED_UP] ?? 0,
            Shipment::STATUS_IN_TRANSIT => $statusCounts[Shipment::STATUS_IN_TRANSIT] ?? 0,
            Shipment::STATUS_DELIVERED => $statusCounts[Shipment::STATUS_DELIVERED] ?? 0,
        ];

        // Breakdown by carrier for Chart
        $carrierCounts = (clone $shipmentsQuery)
            ->join('carriers', 'shipments.carrier_id', '=', 'carriers.id')
            ->select('carriers.name', DB::raw('count(*) as total'))
            ->groupBy('carriers.name')
            ->pluck('total', 'carriers.name')
            ->toArray();

        // Recent shipments
        $recentShipments = (clone $shipmentsQuery)
            ->with(['carrier', 'origin', 'destination', 'customer'])
            ->latest()
            ->take(6)
            ->get();

        // Shipments for Global Live Tracking Map (above KPIs)
        $mapShipments = (clone $shipmentsQuery)
            ->with([
                'carrier',
                'origin',
                'destination',
                'trackingEvents' => fn ($q) => $q->orderBy('event_time', 'asc'),
            ])
            ->latest()
            ->get()
            ->map(function ($s) {
                $waypoints = $s->trackingEvents
                    ->filter(fn ($ev) => $ev->latitude !== null && $ev->longitude !== null)
                    ->values();
                $latestWp = $waypoints->last();

                if ($s->current_status === Shipment::STATUS_DELIVERED) {
                    $liveLat = (float) $s->destination->latitude;
                    $liveLng = (float) $s->destination->longitude;
                    $liveLabel = 'Delivered at ' . $s->destination->name;
                } elseif ($latestWp) {
                    $liveLat = (float) $latestWp->latitude;
                    $liveLng = (float) $latestWp->longitude;
                    $liveLabel = $latestWp->event_type . ' — ' . $latestWp->description;
                } else {
                    $liveLat = (float) $s->origin->latitude;
                    $liveLng = (float) $s->origin->longitude;
                    $liveLabel = 'Origin: ' . $s->origin->name;
                }

                return [
                    'id' => $s->id,
                    'shipment_number' => $s->shipment_number,
                    'status' => $s->current_status,
                    'delay_status' => $s->delay_status,
                    'carrier' => $s->carrier->name,
                    'origin' => [
                        'name' => $s->origin->name,
                        'city' => $s->origin->city,
                        'code' => $s->origin->code,
                        'lat' => (float) $s->origin->latitude,
                        'lng' => (float) $s->origin->longitude,
                    ],
                    'destination' => [
                        'name' => $s->destination->name,
                        'city' => $s->destination->city,
                        'code' => $s->destination->code,
                        'lat' => (float) $s->destination->latitude,
                        'lng' => (float) $s->destination->longitude,
                    ],
                    'live' => [
                        'lat' => $liveLat,
                        'lng' => $liveLng,
                        'label' => $liveLabel,
                    ],
                    'waypoints' => $waypoints->map(fn ($w) => [
                        'lat' => (float) $w->latitude,
                        'lng' => (float) $w->longitude,
                    ])->all(),
                    'url' => route('shipments.show', $s),
                ];
            })
            ->values();

        return view('dashboard', [
            'totalShipments' => $totalShipments,
            'inTransitCount' => $inTransitCount,
            'deliveredCount' => $deliveredCount,
            'delayedCount' => $delayedCount,
            'openExceptionsCount' => $openExceptionsCount,
            'onTimeRate' => $onTimeRate,
            'exceptionRate' => $exceptionRate,
            'avgDelayHours' => round($avgDelayHours, 1),
            'statusCounts' => $allStatuses,
            'carrierCounts' => $carrierCounts,
            'recentShipments' => $recentShipments,
            'mapShipments' => $mapShipments,
        ]);
    }
}
