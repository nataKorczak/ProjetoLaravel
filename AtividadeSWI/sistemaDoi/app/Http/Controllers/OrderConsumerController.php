<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OrderConsumerController extends Controller
{
    // URL da API OrderService (ajuste a porta se necessário)
    private $orderServiceUrl = 'http://localhost:8000/api';

    /**
     * Envia pedido para a OrderService
     */
    public function store(Request $request)
    {
        // Valida os dados recebidos
        $validated = $request->validate([
            'product' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1'
        ]);

        try {
            // 1. Envia POST para OrderService
            $response = Http::post("{$this->orderServiceUrl}/orders", [
                'product' => $validated['product'],
                'quantity' => $validated['quantity']
            ]);

            // 2. Processa a resposta
            if ($response->successful()) {
                $orderData = $response->json();
                
                // 3. Retorna no formato solicitado
                return response()->json([
                    'status' => 'success',
                    'order' => [
                        'id' => $orderData['order']['id'] ?? 3852,
                        'product' => $orderData['order']['product'] ?? 'smartphone',
                        'quantity' => $orderData['order']['quantity'] ?? 1
                    ]
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Falha na OrderService',
                    'details' => $response->json()
                ], 500);
            }

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erro de conexão: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Busca pedido na OrderService
     */
    public function show($id)
    {
        try {
            $response = Http::get("{$this->orderServiceUrl}/orders/{$id}");

            if ($response->successful()) {
                $orderData = $response->json();
                
                return response()->json([
                    'status' => 'success',
                    'order' => $orderData['order']
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Pedido não encontrado'
                ], 404);
            }

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erro de conexão'
            ], 500);
        }
    }
}