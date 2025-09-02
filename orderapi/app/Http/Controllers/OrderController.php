<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class OrderController extends Controller
{
    private $rules= [
        'legalization_date' => 'required|date|date_format:Y-m-d',
        'address' => 'required|string|min:3|max:80',
        'city' => 'required|string|min:3|max:88',
        'causal_id' => 'required|numeric|min:1|max:999999999999999999',
        'observation_id' => 'max:99999999999999999999',
    ];
    private $traductionAttributes = [
      'legalization_date' => 'Fecha de Legalización',
      'address' => 'Dirección',
      'city' => 'Ciudad',
      'causal_id' => 'Causal',
      'observation_id' => 'Observación',
    ];
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::all();
        $orders->load(['causal', 'observation', 'activities']);
        return response()->json($orders, Response::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->applyValidator($request, $this->rules, $this->traductionAttributes);
        if (!empty($data)) {
            return $data;
        }
        $order = Order::create($request->all());
        $response = [
            'message' => 'registro creado exitosamente',
            'order' => $order
        ];
        return response()->json($response, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order = Order::find($id);
        if (is_null($order)) {
            return response()->json(['message' => 'registro no encontrado'], Response::HTTP_NOT_FOUND);
        }
        $order->load(['causal', 'observation', 'activities']);
        return response()->json($order, Response::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $this->applyValidator($request, $this->rules, $this->traductionAttributes);
        if (!empty($data)) {
            return $data;
        }
        $order = Order::find($id);
        if (is_null($order)) {
            return response()->json(['message' => 'registro no encontrado'], Response::HTTP_NOT_FOUND);
        }
        $order->update($request->all());
        $response = [
            'message' => 'registro actualizado exitosamente',
            'order' => $order
        ];
        return response()->json($response, Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $order = Order::find($id);
        if (is_null($order)) {
            return response()->json(['message' => 'registro no encontrado'], Response::HTTP_NOT_FOUND);
        }
        $order->delete();
        $response = [
            'message' => 'registro eliminado exitosamente',
            'order' => $order
        ];
        return response()->json($response, Response::HTTP_OK);
    }

    public function add_activity(string $order_id, string $activity_id)
    {
        $order = Order::find($order_id);
        if(!$order) 
        {
            $response = [
                'errors' => 'No se encuentra la orden',
                'data' => [$order_id, $activity_id]
            ];
            return response()->json($response, Response::HTTP_BAD_REQUEST);
        }
        $activity = Activity::find($activity_id);
        if(!$activity) 
        {
            $response = [
                'errors' => 'No se encuentra la actividad',
                'data' => [$order_id, $activity_id]
            ];
            return response()->json($response, Response::HTTP_BAD_REQUEST);
        }

        //agregar la actividad
        $order->activities()->attach($activity_id);
        $response = [
            'message' => 'Actividad agregada exitosamente',
            'order_activity' => $order->activities
        ];
        return response()->json($response, Response::HTTP_OK);
    }

    public function remove_activity(string $order_id, string $activity_id)
    {
        $order = Order::find($order_id);
        if(!$order) 
        {
            $response = [
                'errors' => 'No se encuentra la orden',
                'data' => [$order_id, $activity_id]
            ];
            return response()->json($response, Response::HTTP_BAD_REQUEST);
        }
        $activity = Activity::find($activity_id);
        if(!$activity) 
        {
            $response = [
                'errors' => 'No se encuentra la actividad',
                'data' => [$order_id, $activity_id]
            ];
            return response()->json($response, Response::HTTP_BAD_REQUEST);
        }
        //eliminar la actividad
        $order->activities()->detach($activity_id);
        $response = [
            'message' => 'Actividad eliminada exitosamente',
            'order_activity' => $order->activities
        ];
        return response()->json($response, Response::HTTP_OK);
    }
}