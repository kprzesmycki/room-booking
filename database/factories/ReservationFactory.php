<?php

namespace Database\Factories;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Reservation>
 */
class ReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // 1. Losowy dzień w przyszłości (od jutra do +30 dni) i godzina (np. 8:00 - 18:00)
        $startsAt = now()
            ->addDays($this->faker->numberBetween(1, 30))
            ->setHour($this->faker->numberBetween(8, 18))
            ->setMinute($this->faker->randomElement([0, 30]))
            ->setSeconds(0);

        // 2. Czas trwania w minutach: od 30 min do 4 godzin (240 min), skok co 30 min
        $durationTime = $this->faker->numberBetween(1, 8) * 30;

        // 3. Maksymalny koniec to 20:00 tego samego dnia
        $maxEnd = $startsAt->copy()->setTime(20, 0);

        return [
            'room_id' => Room::factory(),
            'user_id' => User::factory(),
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addMinutes($durationTime)->min($maxEnd),
        ];
    }

    /**
     * Ustawia konkretny przedział czasowy rezerwacji.
     */
    public function between(string|\DateTimeInterface $start, string|\DateTimeInterface $end): static
    {
        return $this->state(fn (array $attributes) => [
            'starts_at' => Carbon::parse($start),
            'ends_at' => Carbon::parse($end),
        ]);
    }
}
