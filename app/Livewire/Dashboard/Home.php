<?php

namespace App\Livewire\Dashboard;

use App\Models\AnalyticsSnapshot;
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

    protected function sampleChartBars(): array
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

    protected function accountLevelSnapshots()
    {
        $accountIds = Auth::user()->threadsAccounts()->pluck('id');

        return AnalyticsSnapshot::whereIn('threads_account_id', $accountIds)
            ->whereNull('post_id')
            ->whereBetween('date', [now()->subDays(6)->toDateString(), now()->toDateString()])
            ->orderBy('date')
            ->get();
    }

    protected function analytics(): array
    {
        $snapshots = $this->accountLevelSnapshots();

        if ($snapshots->isEmpty()) {
            return [
                'bars' => $this->sampleChartBars(),
                'avgLikes' => 312,
                'avgReply' => 48,
                'followersGrowth' => '+6.4%',
            ];
        }

        $byDate = $snapshots->groupBy(fn ($s) => $s->date->toDateString());
        $maxTotal = $byDate->map(fn ($rows) => $rows->sum('likes') + $rows->sum('replies'))->max() ?: 1;

        $bars = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $rows = $byDate->get($date->toDateString(), collect());
            $total = $rows->sum('likes') + $rows->sum('replies');

            $bars[] = [
                'label' => mb_substr($date->translatedFormat('D'), 0, 3),
                'height' => max(8, (int) round(($total / $maxTotal) * 100)),
                'peak' => $total === $maxTotal,
            ];
        }

        $followersFirst = $snapshots->first()->followers_count ?? 0;
        $followersLast = $snapshots->last()->followers_count ?? 0;
        $growth = $followersFirst > 0 ? (($followersLast - $followersFirst) / $followersFirst) * 100 : 0;

        return [
            'bars' => $bars,
            'avgLikes' => (int) round($snapshots->avg('likes')),
            'avgReply' => (int) round($snapshots->avg('replies')),
            'followersGrowth' => ($growth >= 0 ? '+' : '').number_format($growth, 1).'%',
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
            ->whereIn('status', ['dijadual', 'draf', 'menghantar'])
            ->whereNotNull('scheduled_at')
            ->orderBy('scheduled_at')
            ->limit(4)
            ->get()
            ->map(fn (Post $post) => [
                'title' => \Illuminate\Support\Str::limit(strip_tags($post->caption), 45),
                'time' => $this->relativeDayLabel($post->scheduled_at).', '.$this->malayTime($post->scheduled_at),
                'color' => match ($post->status) {
                    'dijadual' => 'bg-biru-utama',
                    'menghantar' => 'bg-hijau',
                    default => 'bg-kuning',
                },
            ])
            ->all();
    }

    /**
     * Sanctum simpan last_used_at pada setiap token — guna sebagai isyarat "extension aktif baru-baru ini".
     */
    protected function extensionStatus(): ?array
    {
        if (config('services.threads.mode') !== 'extension') {
            return null;
        }

        $token = Auth::user()->tokens()->whereJsonContains('abilities', 'posts:read')->latest('last_used_at')->first();

        $connected = $token?->last_used_at && $token->last_used_at->gt(now()->subMinutes(5));

        return [
            'connected' => $connected,
            'lastSeen' => $token?->last_used_at?->diffForHumans(),
        ];
    }

    public function render()
    {
        $analytics = $this->analytics();

        return view('livewire.dashboard.home', [
            'userName' => explode(' ', Auth::user()?->name ?? 'Aisyah Zulkifli')[0],
            'statCards' => $this->statCards(),
            'chartBars' => $analytics['bars'],
            'avgLikes' => $analytics['avgLikes'],
            'avgReply' => $analytics['avgReply'],
            'followersGrowth' => $analytics['followersGrowth'],
            'upcomingPosts' => $this->upcomingPosts(),
            'extensionStatus' => $this->extensionStatus(),
        ]);
    }
}
