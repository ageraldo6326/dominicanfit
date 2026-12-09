<?php

namespace App\Policies;

use App\Models\BodyFatMeasurement;
use App\Models\User;

class BodyFatMeasurementPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, BodyFatMeasurement $bodyFatMeasurement): bool
    {
        return $user->id === $bodyFatMeasurement->user_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, BodyFatMeasurement $bodyFatMeasurement): bool
    {
        return $user->id === $bodyFatMeasurement->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, BodyFatMeasurement $bodyFatMeasurement): bool
    {
        return $user->id === $bodyFatMeasurement->user_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, BodyFatMeasurement $bodyFatMeasurement): bool
    {
        return $user->id === $bodyFatMeasurement->user_id;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, BodyFatMeasurement $bodyFatMeasurement): bool
    {
        return $user->id === $bodyFatMeasurement->user_id;
    }
}
