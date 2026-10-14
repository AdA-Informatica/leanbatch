@extends('layouts.app')

@section('title', 'Recept bewerken')

@section('content')
    <div class="mx-auto max-w-3xl space-y-8 px-4 py-10 sm:px-6 lg:px-8 lg:py-16">
        <livewire:recipe-form
            :recipe-id="(string) $recipe->getKey()"
            :resume="request()->boolean('resume')"
        />
    </div>
@endsection
