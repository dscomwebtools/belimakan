{{-- UNTUK WALTU LELANG --}}

@props(['endtime'])

<div class="countdown-container absolute bottom-3 left-1/2 z-20 grid -translate-x-1/2 grid-flow-col auto-cols-max gap-1 text-center text-[10px] sm:text-xs"
    data-endtime="{{ \Carbon\Carbon::parse($endtime)->toIso8601String() }}">
    <div class="flex flex-col rounded-lg border border-white/20 bg-black/70 p-1.5 text-white shadow backdrop-blur sm:p-2">
        <span class="countdown font-mono days">
            <span style="--value:0;"></span>
        </span>
        hari
    </div>
    <div class="flex flex-col rounded-lg border border-white/20 bg-black/70 p-1.5 text-white shadow backdrop-blur sm:p-2">
        <span class="countdown font-mono hours">
            <span style="--value:0;"></span>
        </span>
        jam
    </div>
    <div class="flex flex-col rounded-lg border border-white/20 bg-black/70 p-1.5 text-white shadow backdrop-blur sm:p-2">
        <span class="countdown font-mono minutes">
            <span style="--value:0;"></span>
        </span>
        menit
    </div>
    <div class="flex flex-col rounded-lg border border-white/20 bg-black/70 p-1.5 text-white shadow backdrop-blur sm:p-2">
        <span class="countdown font-mono seconds">
            <span style="--value:0;"></span>
        </span>
        detik
    </div>
</div>
