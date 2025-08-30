@extends('layouts.app')

@section('content')
@php use Illuminate\Support\Str; @endphp

 <div class="container">
        <div class="page-header">
            <h1 class="page-title">Mes emprunts</h1>
           
        </div>

        @if($prets->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <p class="empty-text">Vous n'avez aucun emprunt en cours</p>
                <a href="{{ route('bibliotheque.uad') }}" class="btn" style="background-color: var(--uad-blue); color: white;">
                    <i class="fas fa-book"></i> Explorer la bibliothèque
                </a>
            </div>
        @else
            <div class="loans-container">
                @foreach ($prets as $pret)
                    @php
                        $isReturned = !is_null($pret->date_retour);
                        $isLate = !$isReturned && now()->gt($pret->date_emprunt->addDays(30));
                    @endphp
                    
                    <div class="loan-card">
                        <div class="loan-status {{ $isReturned ? 'status-returned' : ($isLate ? 'status-late' : 'status-current') }}">
                            {{ $isReturned ? 'Retourné' : ($isLate ? 'En retard' : 'En cours') }}
                        </div>
                        
                        <h3 class="loan-title">{{ $pret->ouvrage->titre ?? 'Titre non disponible' }}</h3>
                        
                        <div class="loan-details">
                            <div class="loan-detail">
                                <span class="detail-label"><i class="fas fa-calendar-check"></i> Emprunté le</span>
                                <span class="detail-value">{{ $pret->date_emprunt->format('d/m/Y') }}</span>
                            </div>
                            
                            <div class="loan-detail">
                                <span class="detail-label"><i class="fas fa-calendar-times"></i> Retour prévu le</span>
                                <span class="detail-value">
                                    {{ $pret->date_retour ? $pret->date_retour->format('d/m/Y') : $pret->date_emprunt->addDays(30)->format('d/m/Y') }}
                                </span>
                            </div>
                            
                            <div class="loan-detail">
                                <span class="detail-label"><i class="fas fa-exchange-alt"></i> Statut</span>
                                <span class="detail-value">
                                    {{ $pret->date_retour ? 'Retourné' : 'Non retourné' }}
                                </span>
                            </div>
                            
                            <div class="loan-detail">
                                <span class="detail-label"><i class="fas fa-clock"></i> Durée</span>
                                <span class="detail-value">
                                    @if ($pret->date_retour)
                                        {{ $pret->date_emprunt->diffInDays($pret->date_retour) }} jours
                                    @else
                                        {{ $pret->date_emprunt->diffInDays(now()) }} jours (en cours)
                                    @endif
                                </span>
                            </div>
                        </div>
                        
                        <div class="library-badge">
                            <i class="fas fa-bookmark"></i> {{ $pret->site }}
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
