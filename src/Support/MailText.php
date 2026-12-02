<?php

declare(strict_types=1);

namespace Filagora\Core\Support;

use Illuminate\Support\HtmlString;

/**
 * Puts member-written text into a Markdown mail as text. Blade's `{{ }}` escapes HTML but not
 * Markdown, so a thread title, a message subject or a post excerpt could otherwise add its own
 * links and images to mail sent from the site. Markdown's characters become HTML entities:
 * Markdown reads those as plain characters, and the plain-text version of the mail decodes them,
 * so neither shows any trace.
 */
final class MailText
{
    /**
     * @return HtmlString text that mail renders as written
     */
    public static function plain(mixed $text): HtmlString
    {
        return new HtmlString((string) preg_replace_callback(
            '/&(?:#\d+|[a-z]+);|[\\\\`*_{}\[\]()#+\-.!|~:<>\/]/i',
            static fn (array $match): string => strlen($match[0]) > 1 ? $match[0] : '&#'.ord($match[0]).';',
            e((string) $text),
        ));
    }

    /**
     * A translated line for `MailMessage::line()` with every replacement treated as text. The
     * translation itself is the site's own wording and keeps any Markdown it has.
     *
     * @param  array<string, mixed>  $replace
     */
    public static function line(string $key, array $replace = []): HtmlString
    {
        return new HtmlString((string) __($key, array_map(static fn (mixed $value): string => (string) self::plain($value), $replace)));
    }
}
