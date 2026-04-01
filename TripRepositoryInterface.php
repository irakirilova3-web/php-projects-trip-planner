<?php

namespace App\Contracts;

interface TripRepositoryInterface
{
    public function getAllTrips($onlyVisibleTrips);

    public function getTripById($id);

    public function createTrip($data);

    public function updateTrip($id, $data) : bool;

    public function deleteTrip($id);

    public function getTripsCount() : int;
}
