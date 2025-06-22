<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Models\Intervention;
use Barryvdh\DomPDF\Facade\Pdf;

Route::get('/', function () {
    return redirect()->route('filament.admin.auth.login');
    //return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

Route::get('/interventions/{record}/print', function ($record) {
    $intervention = Intervention::with(['intervenant', 'demandeur'])->findOrFail($record);
    //dd($intervention->demandeur); // TEMPORAIRE pour debug
    return view('print.intervention', compact('intervention'));
})->name('interventions.print');

Route::get('/interventions/{record}/pdf', function ($record) {
    $intervention = Intervention::with(['intervenant', 'demandeur'])->findOrFail($record);
    $pdf = Pdf::loadView('pdf.intervention', compact('intervention'));
    return $pdf->download('intervention_' . $intervention->numero_fiche . '.pdf');
})->name('interventions.pdf');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
