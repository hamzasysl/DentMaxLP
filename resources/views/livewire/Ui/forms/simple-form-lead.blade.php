{{-- Lead formu — yalnızca ad soyad + telefon (ve KVKK aydınlatma notu)
     layout="lead"        : dikey (modal)
     layout="lead-inline" : alanlar tek satırda (sayfa içi teklif kartı)
     layout="lead-compact": ad + telefon alt alta, sıkı aralık (hero, açılır pencereler)
     layout="lead-band"   : fotoğraflı bant, beyaz ad + telefon alanları ve altın buton tek satırda (yatay form) --}}
@php
    $inline  = ($layout ?? '') === 'lead-inline';
    $compact = ($layout ?? '') === 'lead-compact';
    $band    = ($layout ?? '') === 'lead-band';
    $field   = $band
        ? 'h-12 w-full rounded-xl border border-white bg-white px-4 text-[16px] text-main-900 placeholder:text-main-400 shadow-[0_12px_30px_-14px_rgba(0,0,0,.5)] transition focus:border-[#e2b979] focus:outline-none focus:ring-4 focus:ring-[#e2b979]/35'
        : 'h-12 w-full rounded-xl border border-main-200 bg-white px-4 text-[15px] text-main-900 placeholder:text-main-300 transition focus:border-brand-500 focus:outline-none focus:ring-4 focus:ring-brand-500/10';
    $label   = $band ? 'mb-2 block text-[13.5px] font-medium text-white' : ($inline ? 'sr-only' : ($compact ? 'mb-1 block text-[12.5px] font-medium text-main-600' : 'mb-1.5 block text-[13px] font-medium text-main-600'));
    $err     = $band ? 'mt-1.5 text-[12.5px] font-medium text-[#ffd6d0]' : 'mt-1.5 text-[12.5px] text-red-600';
    $phoneId = 'phone-' . $formKey;
@endphp

<form wire:submit.prevent="submit" class="relative {{ $compact ? 'space-y-3' : 'space-y-4' }}" novalidate>

    {{-- Honeypot --}}
    <input type="text" wire:model="company" class="hidden" tabindex="-1" autocomplete="off">

    {{-- HATA --}}
    @if($submitFailed)
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-[13.5px] text-red-700">
            <p class="font-semibold">{{ __('forms.consultation.failed-to-receive') }}</p>
            <p class="mt-0.5">{{ __('forms.consultation.failed-to-receive-text') }}</p>
            @if($submitError)<p class="mt-1 font-mono text-[11px] break-all opacity-75">{{ $submitError }}</p>@endif
        </div>
    @endif

    <div class="{{ $band ? 'grid gap-x-4 gap-y-4 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_auto] lg:items-start' : ($inline ? 'grid gap-3 sm:grid-cols-2' : ($compact ? 'space-y-3' : 'space-y-4')) }}">
    {{-- Ad Soyad --}}
    <div>
        <label for="name-{{ $formKey }}" class="{{ $label }}">{{ __('forms.consultation.fields.name') }}</label>
        <input id="name-{{ $formKey }}" type="text" wire:model.blur="name" autocomplete="name"
               placeholder="{{ __('forms.consultation.placeholders.name') }}"
               class="{{ $field }} @error('name') !border-red-400 @enderror">
        @error('name') <p class="{{ $err }}">{{ $message }}</p> @enderror
    </div>

    {{-- Telefon (React) --}}
    <div>
        <label for="{{ $phoneId }}" class="{{ $label }}">{{ __('forms.consultation.fields.phone') }}</label>
        <div wire:ignore class="block w-full"
             data-react-phone
             data-input-id="{{ $phoneId }}"
             data-hidden-target="{{ $phoneId }}_hidden"
             data-theme="light"
             data-shell-class="{{ $band ? 'min-h-[48px] shadow-[0_12px_30px_-14px_rgba(0,0,0,.5)]' : 'min-h-[48px]' }}"
             data-placeholder="{{ __('forms.consultation.placeholders.phone') }}"
             data-search-placeholder="{{ __('forms.consultation.country_search') }}"
             data-country-label="{{ __('forms.consultation.country_label') }}"
             data-invalid-text="{{ __('validation.custom.phone.valid_phone') }}">
        </div>
        <input type="hidden" id="{{ $phoneId }}_hidden" wire:model="phone">
        @error('phone') <p class="{{ $err }}">{{ $message }}</p> @enderror
    </div>

    @if($band)
        <div class="sm:col-span-2 lg:col-span-1">
            <span class="{{ $label }} hidden lg:block" aria-hidden="true">&nbsp;</span>
            <button type="submit" wire:loading.attr="disabled" wire:target="submit"
                    class="group flex h-12 w-full cursor-pointer items-center justify-center gap-2.5 rounded-xl bg-gradient-to-b from-[#e8c07c] to-[#c9973f] px-8 text-[13px] font-semibold uppercase tracking-[0.14em] whitespace-nowrap text-brand-950 shadow-[0_16px_34px_-14px_rgba(0,0,0,.6)] ring-1 ring-white/40 transition hover:from-[#f0cc8c] hover:to-[#d4a24c] disabled:cursor-wait disabled:opacity-70 lg:w-auto">
                <span wire:loading.remove wire:target="submit">{{ $submitLabel ?: 'Hemen Randevu Al' }}</span>
                <span wire:loading wire:target="submit">{{ __('forms.consultation.cta.submitting') }}</span>
                <i wire:loading.remove wire:target="submit" class="fa-solid fa-arrow-right text-[12px] transition group-hover:translate-x-0.5"></i>
            </button>
        </div>
    @endif
    </div>

    <div class="{{ $inline ? 'flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between lg:gap-8' : ($compact ? 'space-y-3' : 'space-y-4') }}">

    {{-- KVKK aydınlatma notu (onay kutusu yok: başvuru kişinin kendi talebi) --}}
    @if($requireConsent)
        <p class="flex items-start gap-2 text-[12px] leading-relaxed {{ $inline ? 'lg:max-w-xl' : '' }} {{ $band ? 'text-white/80' : 'text-main-400' }}">
            <i class="fa-solid fa-lock mt-[3px] text-[10px] {{ $band ? 'text-[#f0cc8c]' : 'text-[#c9973f]' }}"></i>
            <span>
                {!! __('forms.consultation.dm-kvkk', [
                    'link' => '<a href="#kvkk" class="font-semibold ' . ($band ? 'text-white' : 'text-brand-700 hover:text-brand-800') . ' underline underline-offset-2">' . e(__('forms.consultation.dm-kvkk-link')) . '</a>',
                ]) !!}
            </span>
        </p>
    @endif

    {{-- Gönder --}}
    @unless($band)
    <button type="submit" wire:loading.attr="disabled" wire:target="submit"
            class="group relative flex {{ $inline ? 'w-full shrink-0 lg:w-auto' : 'w-full' }} btn-accent cursor-pointer items-center justify-center gap-2 rounded-xl px-5 py-3 text-[12.5px] font-semibold uppercase tracking-[0.14em] whitespace-nowrap disabled:cursor-wait disabled:opacity-70">
        <span wire:loading.remove wire:target="submit">{{ $submitLabel ?: __('forms.consultation.dm-submit') }}</span>
        <span wire:loading wire:target="submit">{{ __('forms.consultation.cta.submitting') }}</span>
        <i wire:loading.remove wire:target="submit" class="fa-solid fa-arrow-right text-[12px] transition group-hover:translate-x-0.5"></i>
    </button>
    @endunless

    </div>

</form>
