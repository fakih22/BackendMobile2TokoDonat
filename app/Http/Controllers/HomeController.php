<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\Models\Category;  
use App\Models\Donat;     
use App\Models\Transaction;     

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $users = User::count();
        $categories = Category::count();
        $donats = Donat::count();
        $transactions = Transaction::count();

        $widget = [
            'users' => $users,
            'categories' => $categories,
            'donats' => $donats,
            'transactions' => $transactions,
        ];

        return view('home', compact('widget'));
    }
}
