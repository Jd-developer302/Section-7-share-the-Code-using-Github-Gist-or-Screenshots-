<?php

if (!function_exists('CalculateVehicles')) {
    /**
     * Calculate how many 5-seat vehicles are required for the given passengers.
     */
    function CalculateVehicles(int $countOfPassengers): int
    {
        $passengers = max(0, $countOfPassengers);

        return (int) ceil($passengers / 5);
    }
}

