<?php

namespace App\Livewire\Calendar;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class CalendarBoard extends Component
{
    public string $monthLabel = 'Julai 2026';

    protected int $today = 12;

    protected function weekdayLabels(): array
    {
        return ['Isn', 'Sel', 'Rab', 'Kha', 'Jum', 'Sab', 'Aha'];
    }

    // TODO(Phase 6/8): ganti data contoh dengan post sebenar dari DB (relationship posts->scheduled_at).
    protected function chipMap(): array
    {
        return [
            2 => [['type' => 'auto', 'time' => '8:00 PG']],
            4 => [['type' => 'draft', 'time' => '2:00 PTG']],
            7 => [['type' => 'auto', 'time' => '8:00 PG'], ['type' => 'auto', 'time' => '6:00 PTG']],
            9 => [['type' => 'draft', 'time' => '10:00 PG']],
            11 => [['type' => 'auto', 'time' => '8:00 PG']],
            14 => [['type' => 'draft', 'time' => '2:00 PTG']],
            16 => [['type' => 'auto', 'time' => '8:00 PG']],
            18 => [['type' => 'auto', 'time' => '6:00 PTG']],
            21 => [['type' => 'draft', 'time' => '10:00 PG']],
            23 => [['type' => 'auto', 'time' => '8:00 PG']],
            25 => [['type' => 'auto', 'time' => '8:00 PG'], ['type' => 'draft', 'time' => '2:00 PTG']],
            28 => [['type' => 'auto', 'time' => '8:00 PG']],
            30 => [['type' => 'draft', 'time' => '10:00 PG']],
        ];
    }

    protected function cellFor(int $day, bool $inMonth, array $chips): array
    {
        $isToday = $inMonth && $day === $this->today;

        return [
            'label' => $day,
            'inMonth' => $inMonth,
            'isToday' => $isToday,
            'chips' => array_map(fn ($c) => [
                'time' => $c['time'],
                'auto' => $c['type'] === 'auto',
            ], $chips),
        ];
    }

    protected function calendarCells(): array
    {
        $chipMap = $this->chipMap();
        $cells = [];

        foreach ([29, 30] as $d) {
            $cells[] = $this->cellFor($d, false, []);
        }

        for ($d = 1; $d <= 31; $d++) {
            $cells[] = $this->cellFor($d, true, $chipMap[$d] ?? []);
        }

        foreach ([1, 2] as $d) {
            $cells[] = $this->cellFor($d, false, []);
        }

        return $cells;
    }

    public function movePost(int $postId, string $newDate): void
    {
        // TODO(Phase 8): kemaskini posts.scheduled_at bila drag-drop dilaksanakan dengan data sebenar.
    }

    public function render()
    {
        return view('livewire.calendar.calendar-board', [
            'weekdayLabels' => $this->weekdayLabels(),
            'calendarCells' => $this->calendarCells(),
        ]);
    }
}
