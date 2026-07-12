<?php

namespace App\Livewire\Generator;

use App\Contracts\CopywritingServiceInterface;
use App\Models\Niche;
use App\Models\Post;
use App\Models\PostMedia;
use App\Services\ShortLinkService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class CopywritingGenerator extends Component
{
    use WithFileUploads;

    public ?int $nicheId = null;

    public string $genLength = 'Sederhana';

    public string $genTone = 'Santai';

    public string $genLang = 'Rojak';

    public string $productLink = '';

    public $productImage = null;

    public ?string $generatedCaption = null;

    public array $generatedHooks = [];

    public array $generatedHashtags = [];

    public function mount(): void
    {
        $this->nicheId = Auth::user()->niches()->first()?->id ?? Niche::orderBy('sort_order')->first()?->id;

        if (session()->has('use_caption_template')) {
            $this->generatedCaption = session()->pull('use_caption_template');
        }
    }

    public function updatedProductImage(): void
    {
        $this->validate([
            'productImage' => ['nullable', 'image', 'max:5120'],
        ]);
    }

    protected function lengthMap(): array
    {
        return ['Pendek' => 'pendek', 'Sederhana' => 'sederhana', 'Panjang' => 'panjang'];
    }

    protected function toneMap(): array
    {
        return ['Santai' => 'santai', 'Hard-sell' => 'hardsell', 'Lucu' => 'lucu', 'Formal' => 'formal'];
    }

    protected function langMap(): array
    {
        return ['BM' => 'bm', 'English' => 'en', 'Rojak' => 'rojak'];
    }

    public function setLength(string $value): void
    {
        $this->genLength = $value;
    }

    public function setTone(string $value): void
    {
        $this->genTone = $value;
    }

    public function setLang(string $value): void
    {
        $this->genLang = $value;
    }

    public function generate(): void
    {
        $this->validate([
            'productLink' => ['nullable', 'url'],
        ]);

        // Elak penyalahgunaan panggilan AI berbayar (OpenAI) — had 20 generate saban minit setiap user.
        $key = 'ai-generate:'.Auth::id();
        if (RateLimiter::tooManyAttempts($key, 20)) {
            $seconds = RateLimiter::availableIn($key);
            $this->addError('generate', "Terlalu banyak percubaan generate. Cuba lagi dalam {$seconds} saat.");

            return;
        }
        RateLimiter::hit($key, 60);

        $niche = Niche::find($this->nicheId);

        $result = app(CopywritingServiceInterface::class)->generate([
            'niche' => $niche?->slug ?? 'bisnes',
            'length' => $this->lengthMap()[$this->genLength],
            'tone' => $this->toneMap()[$this->genTone],
            'language' => $this->langMap()[$this->genLang],
            'product_link' => $this->productLink ?: null,
        ]);

        $this->generatedCaption = $result['caption'];
        $this->generatedHooks = $result['hooks'];
        $this->generatedHashtags = $result['hashtags'];
    }

    protected function persist(string $status, ?string $scheduledAt = null): Post
    {
        $niche = Niche::find($this->nicheId);

        $post = Post::create([
            'user_id' => Auth::id(),
            'niche_id' => $niche?->id,
            'caption' => $this->generatedCaption ?? '',
            'hashtags' => $this->generatedHashtags,
            'language' => $this->langMap()[$this->genLang],
            'tone' => $this->toneMap()[$this->genTone],
            'length' => $this->lengthMap()[$this->genLength],
            'link_original' => $this->productLink ?: null,
            'status' => $status,
            'scheduled_at' => $scheduledAt,
        ]);

        if ($this->productLink) {
            $shortLink = app(ShortLinkService::class)->shorten($this->productLink, Auth::user(), $post);
            $post->update(['short_link_id' => $shortLink->id]);
        }

        if ($this->productImage) {
            // intervention/image: re-encode gambar (buang EXIF & payload polyglot) sebelum simpan.
            $manager = new ImageManager(new Driver);
            $encoded = $manager->read($this->productImage->getRealPath())->toWebp(85);

            $filename = \Illuminate\Support\Str::uuid().'.webp';
            $path = 'post-media/'.$filename;
            \Illuminate\Support\Facades\Storage::disk('public')->put($path, (string) $encoded);

            PostMedia::create([
                'post_id' => $post->id,
                'disk' => 'public',
                'path' => $path,
                'mime' => 'image/webp',
                'order' => 0,
            ]);
        }

        return $post;
    }

    public function saveDraft(): void
    {
        if (! $this->generatedCaption) {
            $this->addError('generate', 'Sila generate caption dahulu.');

            return;
        }

        $this->persist('draf');

        session()->flash('status', 'Draf disimpan.');
        $this->redirect(route('kalendar', absolute: false), navigate: true);
    }

    public function schedulePost(): void
    {
        if (! $this->generatedCaption) {
            $this->addError('generate', 'Sila generate caption dahulu.');

            return;
        }

        try {
            $this->authorize('create', Post::class);
        } catch (AuthorizationException $e) {
            $this->addError('quota', $e->getMessage());

            return;
        }

        $this->persist('dijadual', now()->addDay()->setTime(8, 0)->toDateTimeString());

        session()->flash('status', 'Post dijadualkan.');
        $this->redirect(route('kalendar', absolute: false), navigate: true);
    }

    public function render()
    {
        return view('livewire.generator.copywriting-generator', [
            'niches' => Niche::orderBy('sort_order')->get(),
            'captionText' => $this->generatedCaption ?? '',
            'captionLength' => mb_strlen($this->generatedCaption ?? ''),
            'hooks' => $this->generatedHooks,
            'hashtags' => $this->generatedHashtags,
        ]);
    }
}
