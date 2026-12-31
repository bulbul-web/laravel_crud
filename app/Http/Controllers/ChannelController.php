<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Throwable;

class ChannelController extends Controller
{
    private $apiUrl = 'https://bssjv1.playvanaa.com/api';

    private function api()
    {
        return Http::withHeaders([
            'KEY' => config('services.playvanaa.key'),
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->timeout(30);
    }

    private function getCategories()
    {
        $response = $this->api()->get($this->apiUrl . '/categories');

        if (!$response->successful()) {
            throw new \Exception('Category API request failed.');
        }

        $data = $response->json();

        if (!($data['status'] ?? false)) {
            throw new \Exception('Unable to load categories.');
        }

        return $data['items'] ?? [];
    }

    private function getChannels()
    {
        $response = $this->api()->get($this->apiUrl . '/channels');

        if (!$response->successful()) {
            throw new \Exception('Channel API request failed.');
        }

        return $response->json('items') ?? [];
    }

    private function getServers()
    {
        $response = $this->api()->get($this->apiUrl . '/servers');

        if (!$response->successful()) {
            throw new \Exception('Server API request failed.');
        }

        return $response->json('items') ?? [];
    }

    public function index()
    {
        try {
            $categories = $this->getCategories();

            return view('admin.channel', compact('categories'));

        } catch (Throwable $e) {

            return view('admin.channel', [
                'categories' => [],
                'apiError' => $e->getMessage(),
            ]);
        }
    }

    public function data()
    {
        try {
            $channels = $this->getChannels();
            $servers = $this->getServers();
            $categories = $this->getCategories();

            $categoryMap = collect($categories)->keyBy('id');

            foreach ($channels as &$channel) {

                $channel['category_name'] =
                    $categoryMap[$channel['category_id']]['name']
                    ?? 'Unknown Category';

                $channel['server_count'] = collect($servers)
                    ->where('channel_id', $channel['id'])
                    ->count();
            }

            unset($channel);

            return response()->json([
                'success' => true,
                'channels' => $channels,
                'servers' => $servers,
            ]);

        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer',
        ]);

        try {
            $response = $this->api()->post(
                $this->apiUrl . '/channels',
                $validated
            );

            return response()->json($response->json(), $response->status());

        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $response = $this->api()->get(
                $this->apiUrl . '/channels/' . $id
            );

            return response()->json(
                $response->json(),
                $response->status()
            );

        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer',
        ]);

        try {
            $response = $this->api()->put(
                $this->apiUrl . '/channels/' . $id,
                $validated
            );

            return response()->json($response->json(), $response->status());

        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $response = $this->api()->delete(
                $this->apiUrl . '/channels/' . $id
            );

            return response()->json($response->json(), $response->status());

        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function storeServer(Request $request, $channelId)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url',
        ]);

        $validated['channel_id'] = $channelId;

        try {
            $response = $this->api()->post(
                $this->apiUrl . '/channels/' . $channelId . '/servers',
                $validated
            );

            return response()->json($response->json(), $response->status());

        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateServer(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url',
        ]);

        try {
            $response = $this->api()->put(
                $this->apiUrl . '/servers/' . $id,
                $validated
            );

            return response()->json($response->json(), $response->status());

        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroyServer($id)
    {
        try {
            $response = $this->api()->delete(
                $this->apiUrl . '/servers/' . $id
            );

            return response()->json($response->json(), $response->status());

        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
