@extends('layouts.app')

@section('title', 'Page en construction')
@section('page-title', 'Page en construction')

@section('content')
<div class="flex flex-col items-center justify-center py-20">
    <div class="w-24 h-24 bg-primary-100 dark:bg-primary-900/30 rounded-full flex items-center justify-center mb-6">
        <svg class="w-12 h-12 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
        </svg>
    </div>
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Page en construction</h2>
    <p class="text-gray-500 dark:text-gray-400 text-center max-w-md">
        Cette fonctionnalité sera bientôt disponible. Revenez plus tard !
    </p>
    <a href="{{ route('dashboard') }}" class="mt-6 px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-xl transition-colors">
        Retour au dashboard
    </a>
</div>
@endsection