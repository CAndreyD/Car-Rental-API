<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

class AvailableCarsController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end' => 'required|date|after:start',
            'model' => 'nullable|string|max:100',
        ]);

        $user = JWTAuth::parseToken()->authenticate();
        $categories = optional($user->position)->comfortCategories?->pluck('id') ?? [];

        if (empty($categories)) {
            return response()->json(['message' => 'Нет доступных категорий комфорта'], 403);
        }

        $start = new Carbon($request->query('start'));
        $end = new Carbon($request->query('end'));

        $query = Car::query();
        $query->whereHas('comfortCategory', fn($q) => $q->whereIn('id', $categories));

        $query->whereDoesntHave('bookings', function ($q) use ($start, $end) {
            $q->where(function ($q2) use ($start, $end) {
                $q2->where('start_time', '<', $end)
                    ->where('end_time', '>', $start);
            });
        });


        if ($model = $request->query('model')) {
            $query->where('model', 'like', "%{$model}%");
        }

        $cars = $query->with(['driver', 'comfortCategory'])->get();

        return response()->json($cars);
    }
}
