<div class="flex justify-center">
    <x-popup-card>
        @switch ($step)
            @case ('otp')
                @include('livewire.onboarding.partials.otp')
                @break
            @case ('threads')
                @include('livewire.onboarding.partials.connect-threads')
                @break
            @case ('niche')
                @include('livewire.onboarding.partials.choose-niche')
                @break
            @default
                @include('livewire.onboarding.partials.login-register')
        @endswitch
    </x-popup-card>
</div>
