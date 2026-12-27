<?php

declare(strict_types=1);

use Illuminate\Support\Str;
use Modules\Rentri\Enums\RentriServiceEnum;
use Modules\Rentri\Enums\TransmissionStatusEnum;
use Modules\Rentri\Filament\Resources\RentriTransmissionResource;
use Modules\Rentri\Models\RentriTransmission;
use Modules\Rentri\Tests\TestCase;
use Modules\Xot\Tests\Support\GlobalSearchProbe;

uses(TestCase::class);

/*
 * Ricerca globale delle trasmissioni RENTRI per ID di transazione, con servizio, stato e tentativi nei dettagli.
 * Vedi Modules/Xot/docs/wiki/filament-panel-features.md (Ricerca globale).
 */

beforeEach(function (): void {
    app()->setLocale('it');
});

it('finds a RENTRI transmission by transaction id', function (): void {
    $transactionId = 'TX-'.Str::upper(Str::random(12));
    $transmission = RentriTransmission::factory()->create(['transaction_id' => $transactionId, 'attempts' => 2]);
    RentriTransmission::factory()->create();

    $results = GlobalSearchProbe::search(RentriTransmissionResource::class, 'rentri::admin', $transactionId);

    expect($results)->toHaveCount(1)
        ->and($results[0]->title)->toBe($transactionId)
        ->and($results[0]->url)->toContain('/rentri-transmissions/'.$transmission->id)
        ->and($results[0]->details)->toMatchArray([
            'Servizio' => RentriServiceEnum::FORMULARI->getLabel(),
            'Stato' => TransmissionStatusEnum::SUCCEEDED->getLabel(),
            'Tentativi' => '2',
        ]);
});
