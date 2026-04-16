<div x-data="{ modelOpen: false, minPrice: '', maxPrice: '' }" @keydown.escape="modelOpen = false" class="relative z-10" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div x-show="modelOpen"
        class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
        aria-hidden="true"></div>

    <div x-show="modelOpen" class="fixed z-10 inset-0 overflow-y-auto">
        <div class="flex items-end sm:items-center justify-center min-h-full p-4 text-center sm:p-0">
            <div
                class="relative bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-lg sm:w-full"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                <form id="advanced-filters-form" class="px-4 pt-5 pb-4 sm:p-6 sm:pb-4" style="border: none; padding: 0; margin: 0; background: transparent;" >
                    <div class="sm:flex sm:items-start">
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                {{ __('translation.more filters') }}
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">
                                    {{ __('translation.price range') }}
                                </p>
                                <div class="mt-2">
                                    <input id="min_price" name="min_price" data-filter-min-price="true" type="text"
                                        class="sm:w-[150px] w-[120px] h-[39px] border border-primary rounded-lg flex items-center text-center focus:outline-none text-black text-sm"
                                        placeholder="0$"
                                        x-model="minPrice"
                                        @change="updateFilter('min_price', minPrice)"
                                    />
                                    <span class="text-secondary w-[8px]">-</span>
                                    <input name="max_price" data-filter-max-price="true" type="text"
                                        class="sm:w-[150px] w-[120px] h-[39px] border border-primary rounded-lg flex items-center text-center focus:outline-none text-black text-sm"
                                        placeholder="0$"
                                        x-model="maxPrice"
                                        @change="updateFilter('max_price', maxPrice)"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                        <button id="advanced-filters-apply"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-primaryHover focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:ml-3 sm:w-auto sm:text-sm"
                            @click="handleSubmit()">
                            {{ __('translation.show properties') }}
                        </button>
                        <button id="clear-all-advcanced-filters"
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
                            @click="clearFilters">
                            {{ __('translation.clear all') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>


