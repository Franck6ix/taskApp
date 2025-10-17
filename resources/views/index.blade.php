@extends('Layout.app')

@section('content')

    <x-formulaire />

    <!--to do list-->

    <div class="bg-white rouded-lg shadow-lg overflow-hidden">

        @forelse ($tasks as $task)
            <x-tache :task="$task"/>

        @empty
        @endforelse

    </div>

@endsection
