<div
    class="w-full  h-auto bg-[#F8F9FA] rounded-2xl  @if ($route == 'contact') mt-10 lg:h-[800px] @else mt-0 xl:h-[900px] @endif">
    <div class="  @if ($route == 'contact') px-5 py-6 @else px-8 py-5 @endif">
        @if ($route != 'contact')
            <h1 class="text-black font-semibold text-2xl">{{ __('translation.get in touch') }}</h1>
            <p class="mt-2 text-black font-normal text-base">
                {{ __('translation.send a message and get in touch today!') }}</p>
            <div class="flex gap-[10px] mt-[26px] flex-col-320">
                <a href="tel:{{ $contact }}"
                    class="w-[167px] h-[50px] bg-primary hover:bg-primaryHover  rounded-lg flex justify-center items-center gap-2 cursor-pointer">
                    <i class='bx bxs-phone text-white text-[24px]'></i>
                    <p class="text-white text-base font-semibold">{{ __('translation.call') }}</p>
                </a>
                <a href="https://wa.me/{{ $whatsapp }}" target="_blank"
                    class="w-[167px] h-[50px] bg-primary hover:bg-primaryHover  rounded-lg flex justify-center items-center gap-2">
                    <i class='bx bxl-whatsapp text-white text-[24px]'></i>
                    <p class="text-white text-base font-semibold">{{ __('translation.wattsapp') }}</p>
                </a>
            </div>
            <hr class="mt-8">
        @endif

        <form action="@if (isset($enquirySentRoute)) {{ $enquirySentRoute }} @endif" method="POST"
            class="grid md:grid-cols-2 @if ($route == 'contact') lg:grid-cols-1 mt-0 gap-7 @else xl:grid-cols-1 mt-6 gap-4 @endif grid-cols-1">
            @csrf
            @if (isset($agentId))
                <input type="hidden" name="agent_id" value="{{ $agentId }}">
            @endif
            @if (isset($agencyId))
                <input type="hidden" name="agency_id" value="{{ $agencyId }}">
            @endif
            @if (isset($propertyId))
                <input type="hidden" name="property_id" value="{{ $propertyId }}">
            @endif

            @if (isset($propertyAgentId))
                <div class="w-full p-4 bg-white rounded-2xl border h-[99px]">
                    <label for="name" class="text-sm font-semibold text-black">{{ __('Send to') }}*</label>
                    <select id="name" name="agent_id"
                        class="w-full mt-2 text-black font-normal  focus:outline-none focus:border-transparent placeholder-gray-400">


                        <option value="" selected >
                            Agency</option>
                        @if(!empty($agentName))
                        <option value="{{ $propertyAgentId }}" {{ old('agent_id') == $propertyAgentId ? 'selected' : '' }}>Agent
                            - {{ $agentName }}</option>
                        @endif

                    </select>
                </div>
            @endif
                <label style="margin-left: 7px;margin-bottom: -15px;" for="name"
                        class="text-sm font-semibold text-black">{{ __('translation.your name') }}*</label>
                <div class="w-full p-3 bg-white rounded-2xl border h-[60px]">

                    <input id="name" name="name" value="{{ old('name') }}" type="text"
                        placeholder="{{ __('translation.write your name here') }}"
                        class="w-full text-black font-normal  focus:outline-none focus:border-transparent placeholder-gray-400" required>
                </div>
                <label style="margin-left: 7px;margin-bottom: -15px;"  for="name"
                        class="text-sm font-semibold text-black">{{ __('translation.phone number') }}*</label>

                <div class="w-full p-3 bg-white rounded-2xl border h-[60px]">
                    <input id="number" name="phone" value="{{ old('phone') }}" type="number"
                        placeholder="{{ __('translation.phone number') }}"
                        class="w-full  text-black font-normal  focus:outline-none focus:border-transparent placeholder-gray-400" required>
                </div>
                <label style="margin-left: 7px;margin-bottom: -15px;" for="name"
                        class="text-sm font-semibold text-black">{{ __('translation.email address') }}*</label>

                <div class="w-full p-3 bg-white rounded-2xl border h-[60px]">
                    <input id="name" name="email" value="{{ old('email') }}" type="email"
                        placeholder="{{ __('translation.email address') }}"
                        class="w-full  text-black font-normal  focus:outline-none focus:border-transparent placeholder-gray-400" required>
                </div>
                <label style="margin-left: 7px;margin-bottom: -15px;"  for="name"
                        class="text-sm font-semibold text-black">{{ __('translation.subject') }}*</label>

                <div class="w-full p-3 bg-white rounded-2xl border h-[60px]">
                    <input id="name" name="subject" value="{{ old('subject') }}" type="text"
                        placeholder="{{ __('translation.General Inquiry') }}"
                        class="w-full  text-black font-normal  focus:outline-none focus:border-transparent placeholder-gray-400" required>
                </div>
                <label style="margin-left: 7px;margin-bottom: -15px;" for="name"
                        class="text-sm font-semibold text-black">{{ __('translation.message') }}*</label>

                <div class="w-full p-3 bg-white rounded-2xl border h-[60px]">
                    <textarea  class="w-full  text-black font-normal  focus:outline-none focus:border-transparent placeholder-gray-400"  id="name" name="message" placeholder="{{ __('translation.write your message here') }}" required>{{ old('message') }}</textarea>
                    <!-- <input id="name" name="message" value="{{ old('message') }}" type="text"
                        placeholder="{{ __('translation.write your message here') }}"
                        class="w-full  text-black font-normal  focus:outline-none focus:border-transparent placeholder-gray-400"> -->
                </div>
                {{-- Honeypot: bots fill this, real users don't --}}
                <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off"
                    style="display:none !important; position:absolute; left:-9999px;" aria-hidden="true">

                {{-- reCAPTCHA v3 token (invisible) --}}
                <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response-{{ $route }}">

                @error('g-recaptcha-response')
                    <div class="md:col-span-2 @if ($route == 'contact') lg:col-span-1 @else xl:col-span-1 @endif">
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    </div>
                @enderror

                <div style="margin-top: 25px;" class="md:col-span-2 @if ($route == 'contact') lg:col-span-1 @else xl:col-span-1 @endif">
                    <button type="submit"
                        class="w-full  @if ($route == 'contact') sm:w-[144px] @else w-full @endif h-[50px] bg-primary hover:bg-primaryHover  rounded-lg text-white">{{ __('translation.submit') }}</button>
                </div>
        </form>

@push('scripts')
<script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
<script>
    grecaptcha.ready(function () {
        document.querySelectorAll('form').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                var tokenInput = form.querySelector('[id^="g-recaptcha-response-"]');
                if (!tokenInput || tokenInput.value) return; // already has token, allow submit
                e.preventDefault();
                grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', {action: 'enquiry'}).then(function (token) {
                    tokenInput.value = token;
                    form.submit();
                });
            });
        });
    });
</script>
@endpush

    </div>
</div>
