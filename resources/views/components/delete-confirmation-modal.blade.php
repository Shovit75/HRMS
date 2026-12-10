<div x-data="{ open: false, action: '', itemName: '' }"
     x-on:confirm-delete.window="action = $event.detail.action; itemName = $event.detail.name; open = true"
     x-on:keydown.escape.window="open = false">
    <div x-show="open"
         style="display: none;"
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         role="dialog"
         aria-modal="true"
         aria-labelledby="confirm-delete-title">
        <div class="absolute inset-0 bg-gray-900/60" x-on:click="open = false"></div>
        <div class="relative w-full max-w-md rounded-lg bg-white p-6 shadow-xl dark:bg-gray-800">
            <h2 id="confirm-delete-title" class="text-lg font-medium text-gray-900 dark:text-gray-100">
                Confirm deletion
            </h2>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                Delete <span class="font-medium" x-text="itemName"></span>? This action cannot be undone.
            </p>

            <div class="mt-6 flex flex-col-reverse justify-end gap-3 sm:flex-row">
                <button type="button"
                        x-on:click="open = false"
                        class="rounded-md bg-gray-600 px-4 py-2 text-white hover:bg-gray-700">
                    Cancel
                </button>
                <form method="POST" x-bind:action="action">
                    @csrf
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit"
                            class="w-full rounded-md bg-red-600 px-4 py-2 text-white hover:bg-red-700">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
