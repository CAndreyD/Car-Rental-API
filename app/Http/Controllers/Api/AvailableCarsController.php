<?php

namespace App\Http\Controllers\Api;

use App\Models\Car;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

class AvailableCarsController
{
    public function __invoke(Request $request)
    {

        $user = JWTAuth::parseToken()->authenticate();
        $start = new Carbon($request->query('start'));
        $end = new Carbon($request->query('end'));

        $query = Car::query()
            ->whereHas(
                'category',
                fn($q) =>
                $q->whereIn('id', $user->position->comfortCategories->pluck('id'))
            )
            ->whereDoesntHave('bookings', function ($q) use ($start, $end) {
                $q->where(function ($q2) use ($start, $end) {
                    $q2->whereBetween('start_time', [$start, $end])
                        ->orWhereBetween('end_time', [$start, $end])
                        ->orWhere(function ($q3) use ($start, $end) {
                            $q3->where('start_time', '<=', $start)
                                ->where('end_time', '>=', $end);
                        });
                });
            });

        if ($model = $request->query('model')) {
            $query->where('model', 'like', "%{$model}%");
        }

        return response()->json($query->with('driver', 'category')->get());
    }
}
