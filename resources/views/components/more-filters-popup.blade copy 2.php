<div x-show="modelOpen"
    class="alpine-modal fixed hidden z-50 inset-0 bg-gray-900 bg-opacity-60 h-full overflow-hidden w-full"
    aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen text-center md:items-center sm:block">
        <div x-cloak @click="modelOpen = false" x-show="modelOpen"
            x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-40" aria-hidden="true"></div>

        <div x-cloak x-show="modelOpen" x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative mx-auto shadow-xl rounded-md bg-white max-w-[865px]  sm:h-[95vh] h-[100vh] sm:top-5 overflow-y-auto scroll-bar">
            <div class="p-10 flex justify-between">
                <div class="w-full gap-4 rounded flex items-center justify-start">
                    <img src="/svgs/orange-filter.svg" alt="">
                    <p class="text-black font-bold text-2xl">{{ __('translation.more filters') }}</p>
                </div>
                <button @click="modelOpen = false" class="text-gray-600 focus:outline-none hover:text-gray-700">
                    <i class="bx bx-x text-[24px]"></i>
                </button>
            </div>
            <hr>

            <div class="px-[39px] py-[34px] justify-start items-start text-start">
                <form id="advanced-filters-form" class="w-full"
                    style="border: none; padding: 0; margin: 0; background: transparent;"
                    @keyup.prevent="handleAdvancedFiltersForm($event)"
                    @change.prevent="handleAdvancedFiltersForm($event)"
                    @submit.prevent="handleAdvancedFiltersForm($event)">

                    {{-- Price range --}}
                    <div class="flex flex-wrap lg:gap-[112px] gap-6">
                        <div>
                            <h1 class="text-black font-semibold text-base">{{ __('translation.price range') }}</h1>
                            <div class="flex items-center gap-[10px] mt-5">
                                <input id="min_price" name="min_price" value="{{ request('min_price', '') }}"
                                    type="text"
                                    class="sm:w-[150px] w-[120px] h-[39px] border border-primary rounded-lg flex items-center text-center focus:outline-none text-black text-lg"
                                    placeholder="0$" />
                                <span class="text-secondary w-[8px]">-</span>
                                <input id="max_price" name="max_price" value="{{ request('max_price', '') }}"
                                    type="text"
                                    class="sm:w-[150px] w-[120px] h-[39px] border border-primary rounded-lg flex items-center text-center focus:outline-none text-black text-lg"
                                    placeholder="0$" />
                            </div>
                        </div>
                    </div>
                    {{-- view amenities --}}

                    <hr class="mt-6">
                    <div class="">

                        @php
                            $amenity_categories = \App\Models\AmenityCategory::with('amenities')->get();
                        @endphp
                        @foreach ($amenity_categories as $category)
                            @if ($category->name == 'View')
                                <h1 class="text-black font-semibold text-base mt-5">{{ $category->name }}</h1>

                                <div class="flex flex-wrap items-center gap-[10px] mt-3">

                                    @foreach ($category->amenities as $amenity)
                                        <div class="flex items-center mt-2">
                                            <input id="view_{{ $amenity->id }}" name="amenities[]" type="radio"
                                                value="{{ $amenity->id }}" checked="checked"
                                                class="hidden peer"
                                                {{ in_array($amenity->id, explode(',', request('amenities', ''))) ? 'checked' : '' }} />
                                            <label for="view_{{ $amenity->id }}"
                                                class="text-xs font-normal border border-primary rounded text-primary ml-2 px-8 py-3 cursor-pointer peer-checked:bg-secondary peer-checked:text-white">
                                                {{ $amenity->name }}
                                            </label>
                                        </div>
                                    @endforeach

                                </div>
                            @endif
                        @endforeach

                    </div>

                    <hr class="mt-6">
                    <div class="mt-6">
                        <h1 class="text-black font-semibold text-base">{{ __('translation.bedrooms') }}</h1>
                        <div class="flex flex-wrap items-center gap-[10px] mt-5 button-group-4">
                            <template x-for="n in 10" :key="n">
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="bedrooms" :value="n"
                                        class="form-radio h-6 w-6 text-primary border-primary"
                                        :checked="parseInt('{{ request("bedrooms", "") }}') === n">
                                    <span class="text-primary text-lg font-normal"
                                        x-text="n === 1 ? '{{ __('translation.studio') }}' : n"></span>
                                </label>
                            </template>

                        </div>
                    </div>

                    <hr class="mt-6">
                    <div class="mt-6">
                        <h1 class="text-black font-semibold text-base">{{ __('translation.bathrooms') }}</h1>
                        <div class="flex flex-wrap items-center gap-[10px] mt-5 button-group-5">
                            <template x-for="n in 5" :key="n">
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="bathrooms" :value="n"
                                        class="form-radio-square h-6 w-6 text-primary border-primary"
                                        :checked="parseInt('{{ request("bathrooms", "") }}') === n">
                                    <span class="text-primary text-lg font-normal" x-text="n"></span>
                                </label>
                            </template>
                        </div>
                    </div>
                    <hr class="mt-6">
                    <div class="mt-6">
                        <h1 class="text-black font-semibold text-base">{{ __('translation.floors') }}</h1>
                        <div class="flex flex-wrap  items-center gap-[10px] mt-5 button-group-5">
                            <div x-data="{ floorsvalue: '' }" class="flex items-center space-x-2 gap-2">
                                <!-- Decrease button -->
                                <button type="button"
                                    @click.prevent="floorsvalue = Math.max(0, floorsvalue - 1); handleAdvancedFiltersForm($event)"
                                    class="w-[30px] h-[38px] border border-primary rounded-lg text-primary text-lg font-normal">-</button>

                                <!-- Floors input -->
                                <input min="0" max="100" x-model="floorsvalue" type="number"
                                    name="floors"
                                    class="w-[40px] h-[38px] border border-primary rounded-lg text-primary text-lg font-normal text-center">

                                <!-- Increase button -->
                                <button type="button"
                                    @click.prevent="floorsvalue = Math.min(100, floorsvalue + 1); handleAdvancedFiltersForm($event)"
                                    class="w-[30px] h-[38px] border border-primary rounded-lg text-primary text-lg font-normal">+</button>
                            </div>

                        </div>
                    </div>

                    {{-- amenities --}}
                    <hr class="mt-6">
                    <div class="">

                        @php
                            $amenity_categories = \App\Models\AmenityCategory::with('amenities')->get();
                        @endphp
                        @foreach ($amenity_categories as $category)
                            <h1 class="text-black font-semibold text-base">{{ $category->name }}</h1>

                            <div class="flex flex-wrap items-center gap-[10px] mt-5">

                                @foreach ($category->amenities as $amenity)
                                    <div class="flex items-center mt-2">
                                        <input id="{{ $amenity->id }}" name="amenities[]" type="checkbox"
                                            value="{{ $amenity->id }}"
                                            class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300 focus:ring-blue-500 focus:ring-2"
                                            {{ in_array($amenity->id, explode(',', request('amenities', ''))) ? 'checked' : '' }} />
                                        <label for="{{ $amenity->id }}"
                                            class="text-sm font-normal text-[#575757] ml-2">
                                            {{ $amenity->name }}
                                        </label>
                                    </div>
                                @endforeach

                            </div>
                        @endforeach

                    </div>

                    <hr class="mt-6">
                    <div class="flex justify-end mt-6 gap-3">
                        <button @click.prevent="min_price = ''; max_price = ''" id="clear-all-advanced-filters"
                            class="w-[111px] h-[55px] border border-primary hover:bg-[#EAEAFF] rounded-lg text-primary text-[15px] font-semibold">{{ __('translation.clear all') }}</button>
                        <button @click.prevent="handleAdvancedFiltersForm($event); submitForm(); modelOpen = false"
                            id="advanced-filters-apply"
                            class="w-[202px] h-[55px] bg-primary hover:bg-primaryHover text-white rounded-lg text-[15px] font-semibold">{{ __('translation.show properties') }}</button>
                    </div>
                    <hr class="mt-6">
                </form>
            </div>
        </div>


    </div>
</div>
