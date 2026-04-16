<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContainerController extends Controller
{
    private static $containers = [
        [
            "container_id" => "AB12345",
            "waste_type" => "Plastic",
            "weight_kg" => 200,
            "status" => "Active",
            "tracking_logs" => [
                [
                    "location" => "Warehouse A",
                    "timestamp" => "2026-04-15 10:00",
                    "description" => "Loaded"
                ]
            ]
        ],
        [
            "container_id" => "CD67890",
            "waste_type" => "Chemical",
            "weight_kg" => 800,
            "status" => "Active",
            "tracking_logs" => [
                                [
                    "location" => "Warehouse A",
                    "timestamp" => "2026-04-15 10:00",
                    "description" => "Loaded"
                ]
            ]
        ]
    ];

    public function index()
    {
        return response()->json(self::$containers);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'container_id' => ['required', 'regex:/^[A-Z]{2}[0-9]{5}$/'],
            'waste_type' => 'required',
            'weight_kg' => 'required|numeric|min:10|max:5000'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // cek unique
        foreach (self::$containers as $c) {
            if ($c['container_id'] === $request->container_id) {
                return response()->json([
                    'container_id' => ['ID sudah ada']
                ], 422);
            }
        }

        // conditional validation
        if ($request->waste_type === "Chemical" && $request->weight_kg > 1000) {
            return response()->json([
                'weight_kg' => ['Chemical tidak boleh > 1000kg']
            ], 422);
        }

        $new = [
            "container_id" => $request->container_id,
            "waste_type" => $request->waste_type,
            "weight_kg" => $request->weight_kg,
            "status" => "Active",
            "tracking_logs" => []
        ];

        self::$containers[] = $new;

        return response()->json($new, 201);
    }

    public function archive($id)
    {
        foreach (self::$containers as &$c) {
            if ($c['container_id'] === $id) {
                $c['status'] = "Archived";
                return response()->json($c);
            }
        }

        return response()->json(['message' => 'Not Found'], 404);
    }

    public function destroy($id)
    {
        foreach (self::$containers as $index => $c) {
            if ($c['container_id'] === $id) {
                array_splice(self::$containers, $index, 1);
                return response()->json(['message' => 'Deleted']);
            }
        }

        return response()->json(['message' => 'Not Found'], 404);
    }

    public function search(Request $request)
    {
        $results = self::$containers;

        if ($request->type) {
            $results = array_filter($results, fn($c) =>
                strtolower($c['waste_type']) === strtolower($request->type)
            );
        }

        if ($request->min_weight) {
            $results = array_filter($results, fn($c) =>
                $c['weight_kg'] >= $request->min_weight
            );
        }

        return response()->json(array_values($results));
    }

    public function logs($id)
    {
        foreach (self::$containers as $c) {
            if ($c['container_id'] === $id) {
                return response()->json($c['tracking_logs']);
            }
        }

        return response()->json(['message' => 'Not Found'], 404);
    }
}