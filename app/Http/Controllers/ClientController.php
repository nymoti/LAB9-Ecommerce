<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Http\Resources\ClientResource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        return ClientResource::collection(Client::orderBy('id')->paginate(10));
    }

    public function store(Request $request)
    {
        $client = Client::create($this->validated($request));

        return (new ClientResource($client))->response()->setStatusCode(201);
    }

    public function show(Client $client)
    {
        return new ClientResource($client);
    }

    public function update(Request $request, Client $client)
    {
        $client->update($this->validated($request, $client));

        return $this->show($client);
    }

    public function destroy(Client $client)
    {
        if ($client->orders()->exists()) {
            return response()->json(['message' => 'Client has orders.'], 409);
        }

        $client->delete();

        return response()->noContent();
    }

    private function validated(Request $request, ?Client $client = null): array
    {
        $required = $client ? 'sometimes|required' : 'required';

        return $request->validate([
            'first_name' => [$required, 'string', 'max:255'],
            'last_name' => [$required, 'string', 'max:255'],
            'email' => [$required, 'email', 'max:255', Rule::unique('clients')->ignore($client?->id)],
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string',
        ]);
    }
}
