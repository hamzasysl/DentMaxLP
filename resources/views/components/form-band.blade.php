{{-- Bölümler arası yatay randevu formu: fotoğraf + yeşil perde, beyaz alanlar, altın buton.
     Örn: <x-form-band id="randevu-band" form-key="band" image="img/lp/invisalign/smile-closeup.webp"
                       eyebrow="Hemen randevu al" title="Ücretsiz Bilgi Formu" text="..." /> --}}
@props([
    'id'          => null,
    'formKey'     => 'band',
    'image'       => 'img/lp/invisalign/smile-closeup.webp',
    'position'    => '50% 40%',
    'eyebrow'     => 'Hemen randevu al',
    'title'       => 'Ücretsiz Bilgi Formu',
    'text'        => 'Adınızı ve telefonunuzu bırakın; ekibimiz sizi arayıp sorularınızı yanıtlasın ve size uygun saati birlikte belirlesin.',
    'submitLabel' => 'Hemen Randevu Al',
])
<section @if($id) id="{{ $id }}" @endif class="relative isolate scroll-mt-20 overflow-hidden bg-brand-700">
    {{-- Arka plan: fotoğraf + marka yeşili perde (fotoğraf seçilebilir kalır) --}}
    <img src="{{ asset($image) }}" alt="" aria-hidden="true" loading="lazy"
         class="absolute inset-0 -z-20 h-full w-full object-cover" style="object-position: {{ $position }}">
    <div aria-hidden="true" class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-800/[.88] via-brand-700/[.72] to-brand-600/45"></div>
    <div aria-hidden="true" class="absolute inset-0 -z-10 bg-[radial-gradient(60%_90%_at_100%_0%,rgba(226,185,121,.18),transparent_65%)]"></div>

    <div class="mx-auto max-w-site px-5 py-14 lg:px-8 lg:py-16">
        <div data-reveal class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <p class="flex items-center gap-3 text-[11.5px] font-semibold uppercase tracking-[0.28em] text-[#f0cc8c]"><span class="h-px w-8 bg-[#e2b979]"></span>{{ $eyebrow }}</p>
                <h2 class="mt-3 text-[32px] leading-[1.1] tracking-[-0.02em] text-white lg:text-[42px]">{!! $title !!}</h2>
                <p class="mt-3 max-w-xl text-[15px] leading-relaxed text-white/85">{{ $text }}</p>
            </div>
            <a href="tel:{{ config('brand.contact.phone_link') }}"
               class="group inline-flex shrink-0 items-center gap-3 self-start rounded-full bg-white/10 py-2 pr-5 pl-2 text-white ring-1 ring-white/25 backdrop-blur transition hover:bg-white/15 lg:self-auto">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-brand-800"><i class="fa-solid fa-phone text-[13px]"></i></span>
                <span class="leading-tight">
                    <span class="block text-[11px] uppercase tracking-[0.16em] text-white/70">veya hemen arayın</span>
                    <span class="block text-[15px] font-semibold">{{ config('brand.contact.phone_text') }}</span>
                </span>
            </a>
        </div>

        <div data-reveal style="--d:120ms" class="mt-8">
            <livewire:ui.forms.simple-form :key="'form-band-' . $formKey" layout="lead-band" variant="dark"
                :require-consent="true" :form-key="$formKey" :submit-label="$submitLabel" />
        </div>
    </div>
</section>
