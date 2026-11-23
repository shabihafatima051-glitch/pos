{{-- Global toast stack + confirm dialog. Included once in the app layout. --}}

<div
    x-data="toasts"
    class="pointer-events-none fixed right-4 top-4 z-[60] flex w-80 flex-col gap-2"
>
    <template x-for="t in items" :key="t.id">
        <div
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-x-4"
            x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="pointer-events-auto flex items-start gap-2.5 rounded-lg border bg-white p-3.5 shadow-lg"
            :class="{
                'border-success-100': t.type === 'success',
                'border-danger-100': t.type === 'error',
                'border-warning-100': t.type === 'warning',
                'border-slate-200': !['success','error','warning'].includes(t.type),
            }"
        >
            <x-heroicon-o-check-circle class="mt-0.5 h-5 w-5 shrink-0 text-success-600" x-show="t.type === 'success'" />
            <x-heroicon-o-x-circle class="mt-0.5 h-5 w-5 shrink-0 text-danger-600" x-show="t.type === 'error'" />
            <x-heroicon-o-exclamation-triangle class="mt-0.5 h-5 w-5 shrink-0 text-warning-600" x-show="t.type === 'warning'" />
            <x-heroicon-o-information-circle class="mt-0.5 h-5 w-5 shrink-0 text-primary-600" x-show="!['success','error','warning'].includes(t.type)" />
            <p class="flex-1 text-sm font-medium text-slate-800" x-text="t.message"></p>
            <button type="button" class="text-slate-400 hover:text-slate-600" x-on:click="remove(t.id)">
                <x-heroicon-o-x-mark class="h-4 w-4" />
            </button>
        </div>
    </template>
</div>

<div
    x-data="confirmDialog"
    x-show="open" x-cloak
    class="fixed inset-0 z-[70] flex items-center justify-center p-4"
    role="dialog" aria-modal="true"
>
    <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/50" x-on:click="cancel()"></div>
    <div x-show="open" x-trap="open"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        class="relative w-full max-w-sm rounded-xl bg-white p-5 shadow-xl">
        <div class="flex items-start gap-3">
            <div class="rounded-full bg-danger-50 p-2">
                <x-heroicon-o-exclamation-triangle class="h-5 w-5 text-danger-600" />
            </div>
            <div class="flex-1">
                <h3 class="text-sm font-semibold text-slate-900">Are you sure?</h3>
                <p class="mt-1 text-sm text-slate-600" x-text="message"></p>
            </div>
        </div>
        <div class="mt-4 flex justify-end gap-2">
            <x-ui.button variant="secondary" size="sm" x-on:click="cancel()">Cancel</x-ui.button>
            <x-ui.button variant="danger" size="sm" x-on:click="confirm()">Confirm</x-ui.button>
        </div>
    </div>
</div>

@foreach (['success', 'error', 'warning', 'info'] as $type)
    @if (session()->has($type))
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { message: @json(session($type)), type: @json($type) }
                }));
            });
        </script>
    @endif
@endforeach
