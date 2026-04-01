<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\Activity;
use App\Models\Countries;
use App\Http\Requests\StoreActivityRequest;
use App\Http\Requests\StoreTransportRequest;
use App\Http\Requests\StoreAccommodationRequest;
use App\Http\Requests\TripCreateRequest;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TripController extends Controller {
 
    public function index(){
        $user = Auth::user();
        if (!$user) {
            return view('trips', ['trips' => []]);
        }
        $trips = Trip::with(['destinations.accommodations', 'destinations.activities', 'transports'])
            ->where('user_id', $user->id)
            ->get();
        return view('trips', compact('trips'));
    }

    public function show($id) {
        $trip = Trip::with(['destinations.activities', 'destinations.accommodations', 'transports'])->findOrFail($id);
        return view('trip', compact('trip'));
    }

    

    public function create(){
        $countries = Countries::orderBy('name')->get();
        return view('trips-create', compact('countries'));
    }

    public function store(TripCreateRequest $request){
        // Empêcher les doublons
        $exists = Trip::where('user_id', Auth::id())
            ->where('title', $request->title)
            ->where('starts_at', $request->starts_at)
            ->where('ends_at', $request->ends_at)
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'title' => 'Un voyage identique existe déjà.',
            ]);
        }

        // Données validées par TripCreateRequest.
        $validated = $request->validated();

        $trip = DB::transaction(function () use ($request, $validated) {

            $trip = Trip::create([
                'title'        => $validated['title'],
                'description'  => $validated['description'],
                'starts_at'    => $validated['starts_at'],
                'ends_at'      => $validated['ends_at'],
                'people_count' => $validated['people_count'],
                'user_id'      => Auth::id(),
            ]);

            $country = Countries::findOrFail($validated['country_id']);

            $trip->destinations()->create([
                'country_id'   => $validated['country_id'],
                'country_name' => $country->country_name,
                'city_name'    => $validated['city_name'],
            ]);

            return $trip;
        });

        return redirect()->route('trips.index');
    }


    public function edit($id){
        $trip = Trip::with('destinations')->findOrFail($id);
        /** @var \App\Models\User|null $currentUser */
        $currentUser = Auth::user();

        if (!$currentUser || ($currentUser->id !== $trip->user_id && !$currentUser->isAdmin())) {
            abort(403, 'Accès interdit');
        }

        return view('trips-edit', compact('trip'));
    }

    public function update(TripCreateRequest $request, $id){
        $trip = Trip::findOrFail($id);
        /** @var \App\Models\User|null $currentUser */
        $currentUser = Auth::user();

        if (!$currentUser || ($currentUser->id !== $trip->user_id && !$currentUser->isAdmin())) {
            abort(403, 'Accès interdit');
        }

        DB::transaction(function () use ($request, $trip) {
            $trip->update($request->only(['title', 'description', 'starts_at', 'ends_at', 'people_count']));

            if ($request->has('destinations')) {
                foreach ($request->destinations as $name) {
                    if (!empty($name)) {
                        $trip->destinations()->create(['name' => $name]);
                    }
                }
            }
        });

        return redirect()->route('trips.show', $trip->id)->with('success', 'Voyage mis à jour !');
    }

    // Validation via StoreActivityRequest avant création de l'activité.
    public function storeActivity(StoreActivityRequest $request) {
        Activity::create($request->validated());
        return back()->with('success', 'Activité ajoutée !');
    }

    public function destroy($id) {
        $trip = Trip::findOrFail($id);
        if (Auth::id() !== $trip->user_id) abort(403);

        $trip->delete();
        return redirect()->route('trips.index')->with('success', 'Voyage supprimé.');
    }

    // Validation déplacée vers StoreTransportRequest pour respecter les règles.
    public function storeTransport(StoreTransportRequest $request, $id) {
        $trip = Trip::findOrFail($id);
        // validated() garantit que seuls les champs validés sont transmis.
        $trip->transports()->create($request->validated());

        return back();
    }

    // Validation déplacée vers StoreAccommodationRequest (inclut nights >= 1).
    public function storeAccommodation(StoreAccommodationRequest $request, $destination_id) {
        $destination = Destination::findOrFail($destination_id);
        // validated() garantit que seuls les champs validés sont transmis.
        $destination->accommodations()->create($request->validated());

        return back();
    }
}