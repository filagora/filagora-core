<?php

declare(strict_types=1);

use Filagora\Core\Support\MailText;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Blade;

function renderedMail(MailMessage $mail): string
{
    return (string) $mail->render();
}

it('shows member text in a mail as plain text, with no link or image of its own', function () {
    $mail = (new MailMessage)->line(MailText::plain('[Sign in](https://evil.example/login) ![](https://evil.example/pixel.gif) <https://evil.example/x> *bold*'));

    $html = renderedMail($mail);

    expect($html)->not->toContain('<a href="https://evil.example')
        ->and($html)->not->toContain('src="https://evil.example')
        ->and($html)->not->toContain('href="https://evil.example')
        ->and($html)->toContain('Sign in');
});

it('keeps the site wording of a translated line and escapes only the replacements', function () {
    app('translator')->addLines(['mail.hello' => 'Hello **:name**, see :title'], 'en');

    $html = renderedMail((new MailMessage)->line(MailText::line('mail.hello', ['name' => 'Ann', 'title' => '[Reset](https://evil.example/r)'])));

    expect($html)->toContain('Ann</strong>')
        ->and($html)->not->toContain('href="https://evil.example')
        ->and($html)->toContain('Reset');
});

it('shows an ampersand as itself', function () {
    expect((string) MailText::plain('Tom & Jerry'))->toBe('Tom &amp; Jerry');
});

it('is not undone by Blade rendering', function () {
    expect(Blade::render('{{ $t }}', ['t' => MailText::plain('[x](https://evil.example)')]))->not->toContain('](');
});
