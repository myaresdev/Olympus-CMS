<?php

use Illuminate\Support\Facades\File;

test('the reception manifest lists the image files of the asset folder', function () {
    $folder = public_path('nitro-assets/images/reception');
    $existed = File::isDirectory($folder);
    File::ensureDirectoryExists($folder);
    File::put("$folder/zz-test-b.png", 'x');
    File::put("$folder/zz-test-a.PNG", 'x');
    File::put("$folder/zz-test-notes.txt", 'x');

    try {
        $names = $this->get('/nitro-assets/images/reception/manifest.json')
            ->assertOk()
            ->assertHeader('Cache-Control', 'max-age=60, public')
            ->json();

        expect($names)->toContain('zz-test-a.PNG', 'zz-test-b.png')
            ->not->toContain('zz-test-notes.txt');
        expect(array_search('zz-test-a.PNG', $names))->toBeLessThan(array_search('zz-test-b.png', $names));
    } finally {
        File::delete(["$folder/zz-test-b.png", "$folder/zz-test-a.PNG", "$folder/zz-test-notes.txt"]);
        if (! $existed) {
            File::deleteDirectory(public_path('nitro-assets'));
        }
    }
});

test('the reception manifest is an empty list when the folder is missing', function () {
    $folder = public_path('nitro-assets/images/reception');

    if (File::isDirectory($folder)) {
        $this->markTestSkipped('the asset folder exists on this machine');
    }

    $this->get('/nitro-assets/images/reception/manifest.json')
        ->assertOk()
        ->assertExactJson([]);
});
