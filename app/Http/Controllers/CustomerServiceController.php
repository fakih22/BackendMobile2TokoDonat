<?php

namespace App\Http\Controllers;

use App\Models\CustomerService;
use Illuminate\Http\Request;

class CustomerServiceController extends Controller
{
    public function index()
    {
        $messages = CustomerService::all();
        return view('customer-services.index', compact('messages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        CustomerService::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'message' => $validated['message']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dikirim'
        ]);
    }

    public function destroy($id)
    {
        $message = CustomerService::findOrFail($id);
        $message->delete();

        return redirect()->route('customer-service.index')->with('success', 'Pesan berhasil dihapus');
    }
}
