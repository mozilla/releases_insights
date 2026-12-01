<?php

declare(strict_types=1);

use ReleaseInsights\Beta;

test('Beta->number_betas', function () {
    $obj = new Beta(141);
    expect($obj->number_betas)
        ->toBeInt()
        ->toBe(9); // Make sure that we have 9 betas by default in a cycle

    // 2-week cadence: 5 betas, except 163's stretched year-end Beta (9 betas)
    expect(new Beta(160)->number_betas)->toBe(5);
    expect(new Beta(163)->number_betas)->toBe(9);
});

test('Beta->getLogEndpoints()', function () {
    $obj = new Beta();
    expect($obj->getLogEndpoints())
        ->toHaveKeys([BETA . '.0b1', BETA . '.0b2'])
        ->each->toBeString();
});

test('Beta->getLogEndpoints() URLs use & not &amp;', function () {
    $obj = new Beta();
    $endpoints = $obj->getLogEndpoints();

    expect($endpoints)->toBeArray()->not->toBeEmpty();

    foreach ($endpoints as $url) {
        expect($url)->not->toContain('&amp;');
        expect($url)->toContain('&');
    }
});

test('Beta->crashes()', function () {
    $obj = new Beta();
    expect($obj->crashes())
        ->toBeArray()
        ->toHaveKeys(['summary', '131.0b1']);
});

test('Beta->getLogEndpoints() for a past beta includes RC endpoints', function () {
    $obj = new Beta(141);
    $endpoints = $obj->getLogEndpoints();
    expect($endpoints)
        ->toBeArray()
        ->toHaveKey('141.0rc1');
});

test('Beta->RCStatus()', function () {
    [$is_rc, $count] = (new Beta())->RCStatus();
    expect($is_rc)->toBeBool()->toBeTrue();
    expect($count)->toBeInt()->toBeGreaterThanOrEqual(1);
});
