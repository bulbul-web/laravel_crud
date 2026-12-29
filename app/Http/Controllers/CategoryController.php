<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CategoryController extends Controller
{

    // API Base URL
    private $apiUrl = 'https://bssjv1.playvanaa.com/api/categories';


    // API Header
    private function api(){
        return Http::withHeaders([
            'KEY' => config('services.playvanaa.key'),
            'Accept' => 'application/json',
        ]);
    }


    public function categoryList(){
        $categories = [];
        $error = null;

        try {

            $response = $this->api()->timeout(20)->get($this->apiUrl);

            if ($response->successful() && $response->json('status') === true) {

                $categories = $response->json('items', []);

            } else {

                $error = 'Categories data not found';

            }

        } catch (\Throwable $e) {

            $error = 'API Connection Failed: ' . $e->getMessage();

            report($e);

        }
        return view('admin.category-list', compact('categories', 'error'));
    }

     // Insert Category
    public function storeCategory(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'required|in:0,1',
        ]);

        $response = $this->api()->post($this->apiUrl, [
            'name' => $validated['name'],
            'sort_order' => $validated['sort_order'] ?? null,
            'is_active' => $validated['is_active'],
        ]);

        return response()->json(
            $response->json(),
            $response->status()
        );
    }


    // Update Category
    public function updateCategory(Request $request){
        $validated = $request->validate([
            'id' => 'required|integer',
            'name' => 'required|string|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'required|in:0,1',
        ]);

        $response = $this->api()->post(
            $this->apiUrl . '/update',
            [
                'id' => $validated['id'],
                'name' => $validated['name'],
                'sort_order' => $validated['sort_order'] ?? null,
                'is_active' => $validated['is_active'],
            ]
        );

        return response()->json(
            $response->json(),
            $response->status()
        );
    }


    // Delete Category
    public function deleteCategory($id){
        $response = $this->api()->delete(
            $this->apiUrl . '/delete?id=' . urlencode($id)
        );

        return response()->json(
            $response->json(),
            $response->status()
        );
    }
}
