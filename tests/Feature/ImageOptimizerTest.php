<?php

use App\Services\ImageOptimizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public'));

it('shrinks wide images and leaves smaller ones at their size', function (int $width, int $expected) {
    $path = app(ImageOptimizer::class)->store(UploadedFile::fake()->image('shot.png', $width, 100), 'projects/images');

    expect(getimagesize(Storage::disk('public')->path($path)))->toMatchArray([0 => $expected, 'mime' => 'image/webp']);
})->with([
    'wide' => [3000, 2200],
    'small' => [800, 800],
]);

it('keeps a file it cannot read and gives it no preview', function () {
    $path = app(ImageOptimizer::class)->store(UploadedFile::fake()->createWithContent('shot.png', 'broken'), 'projects/images');

    expect(Storage::disk('public')->get($path))->toBe('broken')
        ->and(app(ImageOptimizer::class)->preview($path))->toBeNull()
        ->and(app(ImageOptimizer::class)->preview('projects/images/missing.png'))->toBeNull();
});
