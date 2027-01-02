<?php

use App\Services\MoyenneMobileService;

test('calcule la moyenne mobile sur trois notes et utilise une fenêtre partielle au début', function () {
    $service = new MoyenneMobileService;

    expect($service->calculer([12, 15, 18, 9]))
        ->toBe([12.0, 13.5, 15.0, 14.0]);
});

test('accepte une fenêtre réglable de trois à cinq notes', function () {
    $service = new MoyenneMobileService;

    expect($service->calculer([10, 20, 15, 5], 5))
        ->toBe([10.0, 15.0, 15.0, 12.5])
        ->and($service->calculer([2, 4, 6, 8, 10], 3))
        ->toBe([2.0, 3.0, 4.0, 6.0, 8.0]);
});

test('retourne une liste vide lorsque aucune note n’est fournie', function () {
    expect((new MoyenneMobileService)->calculer([]))->toBe([]);
});

test('refuse une fenêtre hors des limites autorisées', function (int $fenetre) {
    (new MoyenneMobileService)->calculer([10, 12, 14], $fenetre);
})->with([2, 6])->throws(InvalidArgumentException::class);
