<?php

namespace App\Services;

use Illuminate\Validation\ValidationException;

class DietCatalog
{
    /** @var array<string, mixed>|null */
    private ?array $catalog = null;

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        if ($this->catalog !== null) {
            return $this->catalog;
        }

        $path = database_path('data/dietas-do.json');
        $catalog = is_file($path) ? json_decode(file_get_contents($path), true) : null;
        if (! is_array($catalog)) {
            throw ValidationException::withMessages(['goalCode' => 'El catálogo de dietas no está disponible.']);
        }

        $this->validate($catalog);

        return $this->catalog = $catalog;
    }

    /**
     * @return array<string, mixed>
     */
    public function plan(string $goalCode): array
    {
        $plan = collect($this->all()['plans'])->firstWhere('code', $goalCode);
        if (! is_array($plan)) {
            throw ValidationException::withMessages(['goalCode' => 'Selecciona un objetivo válido.']);
        }

        return $plan;
    }

    /**
     * @param  array<string, mixed>  $catalog
     */
    private function validate(array $catalog): void
    {
        if (array_diff(['version', 'locale', 'notice', 'guide', 'swaps', 'plans'], array_keys($catalog)) !== [] || ! is_array($catalog['plans']) || count($catalog['plans']) !== 5 || ! is_array($catalog['guide']) || ! is_array($catalog['swaps'])) {
            throw ValidationException::withMessages(['goalCode' => 'El catálogo de dietas no cumple su estructura.']);
        }

        foreach ($catalog['plans'] as $plan) {
            if (! is_array($plan) || ! isset($plan['code'], $plan['label'], $plan['description'], $plan['tip'], $plan['days']) || ! is_array($plan['days']) || count($plan['days']) !== 7) {
                throw ValidationException::withMessages(['goalCode' => 'El catálogo de dietas tiene un plan incompleto.']);
            }

            $days = collect($plan['days']);
            $hasInvalidDay = $days->contains(fn (mixed $day): bool => ! is_array($day) || array_diff(['day', 'breakfast', 'lunch', 'snack', 'dinner'], array_keys($day)) !== []);
            if ($days->pluck('day')->all() !== range(1, 7) || $hasInvalidDay) {
                throw ValidationException::withMessages(['goalCode' => 'El catálogo de dietas tiene días inválidos.']);
            }
        }

    }
}
