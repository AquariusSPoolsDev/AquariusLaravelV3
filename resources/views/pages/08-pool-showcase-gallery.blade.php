{{-- POOL SHOWCASE GALLERY PAGE --}}

{{-- EXTENDS DEFAULT LAYOUT --}}
@extends('layout.default')

{{-- PARSE HEADER STRINGS --}}
@php
$imageFileLoc = 'header-pool-gallery.jpg';
$headerTitle = 'showcase_display_heading';
$headerSubtitle = 'showcase_subtitle_heading';
@endphp

{{-- META TAG PAGE --}}
@section('seoData')
   <x-seo.seo
        ogPageTitle="{{__('strings.showcase_title_heading')}}"
        ogDescription="{{__('strings.showcase_meta_description')}}"
        ogImage="{{ asset('assets/images/pool_header/'.$imageFileLoc) }}"
    />
    <x-seo.breadcrumb-schema :items="[
        ['name' => __('strings.showcase_display_heading'), 'url' => route('pool-showcase-gallery')],
    ]" />
@endsection

{{-- MAIN CONTENT STARTS HERE --}}
@section('content')
<div class="mb-6">
    <p class="mb-6">{{__('strings.showcase_body')}}</p>
    <x-reusables.alert color="info">
        <h2 id="howtouse" class="font-semibold text-lg lg:text-xl mb-3 tracking-tight">
            {{__('strings.showcase_how_to_use')}}
        </h2>
        <ol class="list-decimal list-inside text-base flex flex-col gap-2">
            <li>&nbsp;<strong>{{__('strings.showcase_how_to_use_1_title')}}</strong> {{__('strings.showcase_how_to_use_1_body')}}</li>
            <li>&nbsp;<strong>{{__('strings.showcase_how_to_use_2_title')}}</strong> {{__('strings.showcase_how_to_use_2_body')}}</li>
            <li>&nbsp;<strong>{{__('strings.showcase_how_to_use_3_title')}}</strong> {{__('strings.showcase_how_to_use_3_body')}}</li>
            <li>&nbsp;<strong>{{__('strings.showcase_how_to_use_4_title')}}</strong> {{__('strings.showcase_how_to_use_4_body')}}</li>
        </ol>
    </x-reusables.alert>
</div>

<div id="gallery-container" class="image-gallery-container">
    <div class="flex flex-col">
        {{-- Search box, tag filters and reset form one search landmark --}}
        <search>
            {{-- SEARCH INPUT --}}
            <div class="mb-4">
                <label for="search-input" class="font-semibold text-neutral-900 block mb-1.5">{{__('strings.showcase_search_input_title')}}</label>
                @include('components.image-gallery.01-search-input')
            </div>

            {{-- TAGS: the legend names the group of tag checkboxes --}}
            <fieldset class="mb-4">
                <legend class="font-semibold text-neutral-900 block mb-1.5">{{__('strings.showcase_search_filter_tag_title')}}</legend>

                {{-- USE THIS IN SMALLER VIEWPORT --}}
                @include('components.image-gallery.02-tags-small')

                {{-- USE THIS IN LARGER VIEWPORT --}}
                @include('components.image-gallery.03-tags-large')
            </fieldset>

            {{-- RESET BUTTON --}}
            <div class="mb-4">
                @include('components.image-gallery.04-reset-btn')
            </div>
        </search>

        {{-- LOADING INDICATOR --}}
        @include('components.image-gallery.05-loading')

        {{-- NO RESULT MESSAGE --}}
        @include('components.image-gallery.06-no-result-msg')
        
    </div>

    {{-- IMAGE GRID --}}
    <div id="image-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @include('components.image-gallery.grid', ['images' => $images])
    </div>

    {{-- PAGINATION PROVIDED ON LARAVEL --}}
    <div id="pagination" class="mt-6 flex justify-center">
        {{ $images->links() }}
    </div>
</div>
@endsection

@section('cta')
    <x-reusables.cta-banner />
@endsection