@extends('layouts.app')

@section('title', 'Restu Damara | Portfolio')

@section('content')
    @include('sections.navbar')
    @include('sections.hero')
    @include('sections.selected-work')
    @include('sections.core-competencies')
    @include('sections.tools')
    @include('sections.testimonials')
    @include('sections.challenge-projects')
    @include('sections.contact-cta')
    @include('sections.footer')
@endsection
