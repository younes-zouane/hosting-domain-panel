<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Models\Client;
use App\Models\Category;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = Client::with(['category', 'activity'])
            ->latest()
            ->paginate(10);

        return view('admin.clients.index', compact('clients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all()->unique('name')->sortBy('name');
        $activities = Activity::all()->unique('name')->sortBy('name');


        return view('admin.clients.create', compact('categories', 'activities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClientRequest $request)
    {
        $validated = $request->validated();

        // 1️⃣ Create user automatically for the client
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role' => 'client',
        ]);

        // 2️⃣ Create client linked to this user
        $client = Client::create(array_merge($validated, [
            'user_id' => $user->id
        ]));

        // 3️⃣ Optional: show temporary password in session
        return redirect()
            ->route('admin.clients.index')
            ->with('success', "Client created successfully.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
      return redirect()->route('admin.clients.edit', $client);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
        $categories = Category::orderBy('name')->get();
        $activities = Activity::orderBy('name')->get();

        return view('admin.clients.edit', compact('client', 'categories', 'activities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClientRequest $request, Client $client)
    {
        $validated = $request->validated();

        $client->update($validated);

        // 1️⃣ Update linked user if email or name changed
        if ($client->user) {
            $client->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'] 
                    ? bcrypt($validated['password']) 
                    : $client->user->password,
            ]);
        }

        return redirect()
            ->route('admin.clients.index')
            ->with('success', 'Client updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()
            ->route('admin.clients.index')
            ->with('success', 'Client deleted successfully.');
    }
}
