<?php

declare(strict_types=1);

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Mckenziearts\LivewireMarkdownEditor\Livewire\MarkdownEditor;

it('renders successfully', function (): void {
    Livewire\Livewire::test(MarkdownEditor::class)
        ->assertOk();
});

it('display correct editor content value', function (): void {
    Livewire\Livewire::test(MarkdownEditor::class)
        ->set('content', 'foo')
        ->assertSet('content', 'foo');
});

it('names the textarea with the default label', function (): void {
    Livewire\Livewire::test(MarkdownEditor::class)
        ->assertSeeHtml('aria-label="Markdown content"');
});

it('names the textarea with the given label', function (): void {
    Livewire\Livewire::test(MarkdownEditor::class, ['label' => 'Your reply'])
        ->assertSeeHtml('aria-label="Your reply"')
        ->assertDontSeeHtml('aria-label="Markdown content"');
});

it('gives every icon-only toolbar button an accessible name', function (): void {
    $html = Livewire\Livewire::test(MarkdownEditor::class)->html();

    preg_match_all('/<button\b[^>]*\btitle="[^>]*>/', $html, $buttons);

    expect($buttons[0])->not->toBeEmpty()
        ->each->toContain('aria-label="');
});

it('documents in the README exactly the styling hooks the view renders', function (): void {
    $html = Livewire\Livewire::test(MarkdownEditor::class)->html();
    $readme = (string) file_get_contents(__DIR__.'/../../README.md');

    preg_match_all('/\s(data-markdown-editor(?:-[a-z]+)*)[\s>]/', $html, $rendered);
    preg_match_all('/^\| `(data-markdown-editor(?:-[a-z]+)*)`/m', $readme, $documented);

    $rendered = array_values(array_unique($rendered[1]));
    sort($rendered);
    $documented = $documented[1];
    sort($documented);

    expect($documented)->toHaveCount(13)
        ->and($rendered)->toBe($documented);
});

it('keeps the structural styling hooks when the toolbar and upload are disabled', function (string $hook): void {
    $html = Livewire\Livewire::test(MarkdownEditor::class, ['showToolbar' => false, 'showUpload' => false])->html();

    expect($html)->toMatch('/\s'.$hook.'[\s>]/');
})->with([
    'data-markdown-editor',
    'data-markdown-editor-frame',
    'data-markdown-editor-header',
    'data-markdown-editor-tabs',
    'data-markdown-editor-tab',
    'data-markdown-editor-textarea',
    'data-markdown-editor-preview',
    'data-markdown-editor-footer',
    'data-markdown-editor-help',
]);

it('rejects html file uploads', function (): void {
    Storage::fake('local');

    $htmlFile = UploadedFile::fake()->createWithContent(
        'phishing.html',
        '<html><body>phishing</body></html>',
    );

    Livewire\Livewire::test(MarkdownEditor::class)
        ->set('attachments', [$htmlFile])
        ->assertHasErrors(['attachments.0']);

    expect(Storage::disk('local')->allFiles())->toBeEmpty();
});

it('rejects svg file uploads by default', function (): void {
    Storage::fake('local');

    $svgFile = UploadedFile::fake()->createWithContent(
        'payload.svg',
        '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>',
    );

    Livewire\Livewire::test(MarkdownEditor::class)
        ->set('attachments', [$svgFile])
        ->assertHasErrors(['attachments.0']);

    expect(Storage::disk('local')->allFiles())->toBeEmpty();
});

it('rejects files with disallowed extension even if renamed', function (): void {
    Storage::fake('local');

    $exeFile = UploadedFile::fake()->createWithContent(
        'malware.exe',
        'MZ binary content',
    );

    Livewire\Livewire::test(MarkdownEditor::class)
        ->set('attachments', [$exeFile])
        ->assertHasErrors(['attachments.0']);

    expect(Storage::disk('local')->allFiles())->toBeEmpty();
});

it('rejects files exceeding the configured max size', function (): void {
    Storage::fake('local');
    config()->set('livewire-markdown-editor.upload.max_size', 100);

    $largeImage = UploadedFile::fake()->image('large.png')->size(200);

    Livewire\Livewire::test(MarkdownEditor::class)
        ->set('attachments', [$largeImage])
        ->assertHasErrors(['attachments.0']);

    expect(Storage::disk('local')->allFiles())->toBeEmpty();
});

it('accepts valid image uploads and inserts sanitized markdown', function (): void {
    Storage::fake('local');

    $image = UploadedFile::fake()->image('photo.png');

    Livewire\Livewire::test(MarkdownEditor::class)
        ->set('attachments', [$image])
        ->assertHasNoErrors()
        ->assertSet('attachments', []);

    expect(Storage::disk('local')->allFiles())->toHaveCount(1);
});

it('sanitizes malicious filenames to prevent markdown breakout', function (): void {
    Storage::fake('local');

    $image = UploadedFile::fake()->image('evil](javascript:alert(1))![x.png');

    $component = Livewire\Livewire::test(MarkdownEditor::class)
        ->set('attachments', [$image])
        ->assertHasNoErrors();

    $content = (string) $component->get('content');

    expect($content)
        ->not->toContain('](javascript:')
        ->not->toContain(')![')
        ->not->toContain('](http://evil')
        ->toMatch('/^\n!\[[^\[\]\(\)]*\]\([^)]+\)\n$/');
});

it('generates a random filename on disk independent of client input', function (): void {
    Storage::fake('local');

    $image = UploadedFile::fake()->image('original-name.png');

    Livewire\Livewire::test(MarkdownEditor::class)
        ->set('attachments', [$image])
        ->assertHasNoErrors();

    $files = Storage::disk('local')->allFiles();

    expect($files)->toHaveCount(1);
    expect($files[0])->not->toContain('original-name');
    expect($files[0])->toEndWith('.png');
});
