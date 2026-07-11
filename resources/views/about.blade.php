@extends('layouts.layouts')
@section('title', 'Tentang Kami')
@section('content')

    <div class="relative overflow-hidden bg-[#faf8f5] p-30 border-b border-[#ebdcb9]/30">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-center">

            <div class="space-y-6 text-left ml-10    text-green-900 ">

                <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">
                    Tentang Kami
                </h1>
                <p>
                    Byte & Brew Coffee & Eatery adalah kedai kopi laboratorium pembelajaran digital dari Himatifta
                    Universitas Dr. Soetomo Surabaya. Tempat di mana kopi berkualitas premium bertemu dengan pengalaman
                    digital yang modern dan nyaman.
                </p>
                <p>
                    Kami berkomitmen untuk menyediakan ruang kreatif bagi mahasiswa untuk belajar, berkolaborasi, dan
                    berinovasi dengan dukungan fasilitas teknologi modern serta sajian kopi kualitas terbaik.
                </p>
            </div>
            <div class="flex justify-center">
                    <img src="{{ asset('assets/img/kopi.webp') }}" 
                         alt="Suasana Cafe Byte & Brew" 
                         class="w-full max-w-xl h-[350px] object-cover rounded-2xl shadow-md">
            </div>
        </div>
    </div>

@endsection
