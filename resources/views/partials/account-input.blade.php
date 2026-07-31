<div class="flex flex-col gap-[12px]">


    <label class="text-[12px] uppercase font-bold text-[#6C7275]">

        {{ $label }}

    </label>



    <input

        type="{{ $type ?? 'text' }}"

        name="{{ $name ?? '' }}"

        value="{{ old($name ?? '', $value ?? '') }}"

        placeholder="{{ $placeholder }}"

        class="h-[40px] w-full border border-[#CBCBCB] rounded-[6px] px-[16px] text-[16px] font-[Inter] text-[#141718] outline-none"

    >



    @if(isset($name))

        @error($name)

            <p class="text-red-500 text-sm">

                {{ $message }}

            </p>

        @enderror

    @endif


</div>