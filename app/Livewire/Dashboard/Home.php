<?php

namespace App\Livewire\Dashboard;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Home extends Component
{
    protected function statCards(): array
    {
        $user = Auth::user();
        $scheduledCount = $user->posts()->where('status', 'dijadual')->count();
        $publishedCount = $user->posts()->where('status', 'diterbitkan')->count();

        $subscription = $user->subscription;
        $planName = $subscription?->plan?->name ?? 'Belum melanggan';
        $planNote = match (true) {
            ! $subscription => 'Pilih plan untuk mula',
            (bool) $subscription->plan?->posts_per_month => "{$subscription->plan->posts_per_month} post/bulan",
            default => 'Post tanpa had',
        };

        $daysLeft = $subscription?->current_period_end
            ? max(0, (int) ceil(now()->diffInDays($subscription->current_period_end, false)))
            : 0;
        $renewNote = $subscription?->current_period_end
            ? 'Renew '.$subscription->current_period_end->translatedFormat('d M Y')
            : 'Tiada langganan aktif';

        return [
            ['label' => 'Post Dijadual', 'value' => (string) $scheduledCount, 'note' => 'Akan diterbitkan', 'noteColor' => 'text-hijau', 'highlight' => false],
            ['label' => 'Post Diterbitkan', 'value' => (string) $publishedCount, 'note' => 'Jumlah keseluruhan', 'noteColor' => 'text-teks-muted', 'highlight' => false],
            ['label' => 'Plan Semasa', 'value' => $planName, 'note' => $planNote, 'noteColor' => 'text-biru-utama', 'highlight' => true],
            ['label' => 'Hari Baki Langganan', 'value' => (string) $daysLeft, 'unit' => 'hari', 'note' => $renewNote, 'noteColor' => 'text-warning', 'highlight' => false],
        ];
    }

    // TODO(Phase 10): ganti dengan data sebenar dari analytics_snapshots (PullThreadsInsightsJob).
    protected function chartBars(): array
    {
        return [
            ['label' => 'Isn', 'height' => 48, 'peak' => false],
            ['label' => 'Sel', 'height' => 66, 'peak' => false],
            ['label' => 'Rab', 'height' => 58, 'peak' => false],
            ['label' => 'Kha', 'height' => 84, 'peak' => true],
            ['label' => 'Jum', 'height' => 96, 'peak' => true],
            ['label' => 'Sab', 'height' => 70, 'peak' => false],
            ['label' => 'Aha', 'height' => 52, 'peak' => false],
        ];
    }

    protected function relativeDayLabel(\Illuminate\Support\Carbon $date): string
    {
        return match (true) {
            $date->isToday() => 'Hari ini',
            $date->isTomorrow() => 'Esok',
            default => $date->translatedFormat('d M'),
        };
    }

    protected function malayTime(\Illuminate\Support\Carbon $date): string
    {
        return $date->format('g:i').' '.($date->hour < 12 ? 'PG' : 'PTG');
    }

    protected function upcomingPosts(): array
    {
        return Auth::user()->posts()
            ->whereIn('status', ['dijadual', 'draf'])
            ->whereNotNull('scheduled_at')
            ->orderBy('scheduled_at')
            ->limit(4)
            ->get()
            ->map(fn (Post $post) => [
                'title' => \Illuminate\Support\Str::limit(strip_tags($post->caption), 45),
                'time' => $this->relativeDayLabel($post->scheduled_at).', '.$this->malayTime($post->scheduled_at),
                'color' => $post->status === 'dijadual' ? 'bg-biru-utama' : 'bg-kuning',
            ])
            ->all();
    }

    public function render()
    {
        return view('livewire.dashboard.home', [
            'userName' => explode(' ', Auth::user()?->name ?? 'Aisyah Zulkifli')[0],
            'statCards' => $this->statCards(),
            'chartBars' => $this->chartBars(),
            'upcomingPosts' => $this->upcomingPosts(),
        ]);
    }
}
