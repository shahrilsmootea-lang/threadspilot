<?php

namespace App\Livewire\Calendar;

use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class CalendarBoard extends Component
{
    public int $year;

    public int $month;

    public function mount(): void
    {
        $this->year = (int) now()->year;
        $this->month = (int) now()->month;
    }

    public function previousMonth(): void
    {
        $cursor = Carbon::create($this->year, $this->month, 1)->subMonth();
        $this->year = $cursor->year;
        $this->month = $cursor->month;
    }

    public function nextMonth(): void
    {
        $cursor = Carbon::create($this->year, $this->month, 1)->addMonth();
        $this->year = $cursor->year;
        $this->month = $cursor->month;
    }

    protected function weekdayLabels(): array
    {
        return ['Isn', 'Sel', 'Rab', 'Kha', 'Jum', 'Sab', 'Aha'];
    }

    protected function malayTime(Carbon $date): string
    {
        return $date->format('g:i').' '.($date->hour < 12 ? 'PG' : 'PTG');
    }

    public function movePost(int $postId, string $newDate): void
    {
        $post = Post::where('id', $postId)->where('user_id', Auth::id())->first();

        if (! $post || ! in_array($post->status, ['dijadual', 'draf'], true)) {
            return;
        }

        $time = $post->scheduled_at?->format('H:i:s') ?? '08:00:00';
        $post->update(['scheduled_at' => "{$newDate} {$time}"]);
    }

    protected function calendarCells(Carbon $monthStart, Carbon $today, $postsByDay): array
    {
        $startOfGrid = $monthStart->copy()->startOfWeek(Carbon::MONDAY);
        $endOfGrid = $monthStart->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $cells = [];
        $cursor = $startOfGrid->copy();

        while ($cursor->lte($endOfGrid)) {
            $iso = $cursor->toDateString();
            $inMonth = $cursor->month === $monthStart->month;

            $cells[] = [
                'label' => $cursor->day,
                'dateIso' => $iso,
                'inMonth' => $inMonth,
                'isToday' => $inMonth && $cursor->isSameDay($today),
                'chips' => $postsByDay->get($iso, collect())->map(fn (Post $post) => [
                    'id' => $post->id,
                    'time' => $this->malayTime($post->scheduled_at),
                    'status' => $post->status,
                    'auto' => $post->status === 'dijadual',
                ])->all(),
            ];

            $cursor->addDay();
        }

        return $cells;
    }

    public function render()
    {
        $monthStart = Carbon::create($this->year, $this->month, 1);
        $gridStart = $monthStart->copy()->startOfWeek(Carbon::MONDAY);
        $gridEnd = $monthStart->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $posts = Auth::user()->posts()
            ->whereIn('status', ['dijadual', 'draf', 'menghantar'])
            ->whereBetween('scheduled_at', [$gridStart->startOfDay(), $gridEnd->endOfDay()])
            ->orderBy('scheduled_at')
            ->get()
            ->groupBy(fn (Post $post) => $post->scheduled_at->toDateString());

        return view('livewire.calendar.calendar-board', [
            'monthLabel' => $monthStart->translatedFormat('F Y'),
            'weekdayLabels' => $this->weekdayLabels(),
            'calendarCells' => $this->calendarCells($monthStart, now(), $posts),
        ]);
    }
}
