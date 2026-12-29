<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CategoryController extends Controller
{
    public function categoryList(){
        $categories = [];
        $error = null;

        try {

            $response = Http::withHeaders([
                'KEY' => config('services.playvanaa.key')
            ])
            ->timeout(20)
            ->get('https://bssjv1.playvanaa.com/api/categories');

            if ($response->successful() && $response->json('status') === true) {

                $categories = $response->json('items', []);

            } else {

                $error = 'Categori data not found';

            }

        } catch (\Throwable $e) {

            $error = 'API Connection Failed: ' . $e->getMessage();

            report($e);

        }
        return view('admin.category-list', compact('categories', 'error'));
    }
}
