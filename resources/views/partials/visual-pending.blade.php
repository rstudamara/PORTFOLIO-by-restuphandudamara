{{-- Background art for projects without visuals yet: dot grid, plus a wireframe sketch on the dark variant --}}
<div aria-hidden="true" class="absolute inset-0 overflow-hidden {{ $dark ? 'bg-[#141414]' : '' }}">
    <div class="absolute inset-0 [background-size:22px_22px] {{ $dark ? 'bg-[radial-gradient(#2e2e2e_1px,transparent_1px)]' : 'bg-[radial-gradient(#d4d4d4_1px,transparent_1px)]' }}"></div>
    @if ($dark)
        <img src="{{ asset('assets/images/skill/skill-icon-1.png') }}" alt=""
             class="absolute left-1/2 top-[40%] w-[62%] max-w-[280px] -translate-x-1/2 -translate-y-1/2 invert opacity-50">
    @endif
</div>
