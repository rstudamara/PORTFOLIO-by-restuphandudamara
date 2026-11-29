@extends('layouts.app')

@section('content')
    @include('sections.navbar')
    @include('sections.hero')
    @include('sections.about')
    @include('sections.selected-work')
    @include('sections.core-competencies')
    @include('sections.tools')
    @include('sections.testimonials')
    {{-- hidden until these have real content --}}
    {{-- @include('sections.challenge-projects') --}}
    @include('sections.contact-cta')

@endsection
