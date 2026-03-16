@props([
    'id' => 'notification',
])

<div x-data="{ 
    show: false, 
    message: '', 
    type: 'success',
    timeout: null,
    showNotification(detail) {
        this.message = detail.message;
        this.type = detail.type || 'success';
        this.show = true;
        
        if (this.timeout) clearTimeout(this.timeout);
        this.timeout = setTimeout(() => { this.show = false }, 4000);
    }
}" 
x-on:notify.window="showNotification($event.detail)"
x-show="show" 
x-transition:enter="transition ease-out duration-300"
x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
x-transition:leave="transition ease-in duration-200"
x-transition:leave-start="opacity-100"
x-transition:leave-end="opacity-0"
class="fixed bottom-4 right-4 z-[100] w-full max-w-sm overflow-hidden rounded-xl border bg-white shadow-2xl"
:class="{
    'border-emerald-100 shadow-emerald-500/10': type === 'success',
    'border-red-100 shadow-red-500/10': type === 'error',
    'border-amber-100 shadow-amber-500/10': type === 'warning',
    'border-blue-100 shadow-blue-500/10': type === 'info'
}"
style="display: none;">
    <div class="p-4">
        <div class="flex items-start gap-4">
            <div class="flex-shrink-0">
                <template x-if="type === 'success'">
                    <div class="rounded-full bg-emerald-50 p-1 text-emerald-500">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                </template>
                <template x-if="type === 'error'">
                    <div class="rounded-full bg-red-50 p-1 text-red-500">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                </template>
            </div>
            <div class="flex-1 pt-0.5">
                <p class="text-sm font-bold text-surface-900" x-text="type === 'success' ? '¡Éxito!' : 'Aviso'"></p>
                <p class="mt-1 text-sm text-surface-500 font-medium" x-text="message"></p>
            </div>
            <button @click="show = false" class="inline-flex flex-shrink-0 rounded-lg p-1 text-surface-400 hover:bg-surface-50 hover:text-surface-500 transition-colors">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
            </button>
        </div>
    </div>
    <div class="h-1 bg-surface-100">
        <div class="h-full bg-emerald-500 transition-all duration-[4000ms] ease-linear" :style="show ? 'width: 0%' : 'width: 100%'" :class="{'bg-emerald-500': type === 'success', 'bg-red-500': type === 'error'}"></div>
    </div>
</div>
