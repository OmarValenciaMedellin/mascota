<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class TiendaController extends Controller
{
    public function index()
    {
        $productos = Producto::all();
        return view('tienda.index', compact('productos'));
    }

    public function show(Producto $producto)
    {
        return view('tienda.show', compact('producto'));
    }

    public function comprar(Request $request, Producto $producto)
    {
        $stripe = new \Stripe\StripeClient(config('services.stripe.secret'));

        $session = $stripe->checkout->sessions->create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'mxn',
                    'product_data' => [
                        'name' => $producto->nombre,
                        'description' => $producto->descripcion,
                    ],
                    'unit_amount' => intval($producto->precio * 100),
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('tienda.compra-exitosa', $producto),
            'cancel_url' => route('tienda.compra-cancelada', $producto),
        ]);

        return redirect($session->url);
    }

    public function compraExitosa(Producto $producto)
    {
        return view('tienda.compra-exitosa', compact('producto'));
    }

    public function compraCancelada(Producto $producto)
    {
        return view('tienda.compra-cancelada', compact('producto'));
    }
}
