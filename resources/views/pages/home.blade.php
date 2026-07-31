@extends('layouts.app')


@section('title', 'Home')


@section('content')


    <!-- Hero Section -->
    @include('sections.hero')


    <!-- Categories -->
    @include('sections.categories')


    <!-- New Arrivals -->
    @include('sections.featured-products')


    <!-- Features -->
    @include('sections.features')


    <!-- Best Deals / Promotional Content -->
    @include('sections.best-deals')


    <!-- Promotional Banners -->
    @include('sections.banners')


    <!-- Newsletter -->
    @include('sections.newsletter')


@endsection