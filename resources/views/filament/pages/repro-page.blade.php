<x-filament-panels::page>
    {{-- Live scrollY readout so the jump is visible/measurable in any browser --}}
    <div
        x-data="{ y: 0 }"
        x-init="const u = () => y = Math.round(window.scrollY); u(); window.addEventListener('scroll', u, { passive: true })"
        style="position: fixed; top: .5rem; right: .5rem; z-index: 99999; padding: .35rem .6rem; border-radius: .375rem; background: #111; color: #0f0; font: 600 13px/1 ui-monospace, monospace;"
    >scrollY: <span x-text="y"></span></div>

    <x-filament::section>
        <x-slot name="heading">How to reproduce</x-slot>
        <ol style="list-style: decimal; padding-left: 1.25rem; line-height: 1.7;">
            <li>Scroll down so the orange <strong>“Open confirmation modal”</strong> button is near the top of the viewport but still visible (scrollY &gt; 0).</li>
            <li>Click it, then press <strong>Confirm</strong> (or Cancel, or Escape).</li>
            <li>On close, the page <strong>scroll-jumps upward</strong> — watch the scrollY badge snap toward 0.</li>
        </ol>
        <p style="margin-top: .75rem; color: #b45309;">
            Expected: closing the modal leaves scrollY unchanged. Actual (Filament v5.7.x): the page scrolls up.
        </p>
    </x-filament::section>

    {{-- Spacer above so the trigger sits mid-page and there is room to scroll --}}
    <div style="height: 40vh; display: flex; align-items: center; justify-content: center; color: #9ca3af;">
        ↑ scroll target — filler above the button ↑
    </div>

    <div style="display: flex; justify-content: center; padding: 1.5rem 0;">
        {{ $this->demoAction }}
    </div>

    {{-- Tall filler below so the document is scrollable --}}
    <div style="height: 200vh; display: flex; align-items: flex-start; justify-content: center; padding-top: 2rem; color: #9ca3af;">
        filler below the button (keeps the page scrollable)
    </div>

    <x-filament-actions::modals />
</x-filament-panels::page>
