<?php

declare(strict_types=1);

namespace ProudNerds\PnCategoryFilter\Utility;

/**
 * Turns RTE markup into text with the word breaks a visitor sees.
 * strip_tags() alone glues adjacent blocks together ("<li>A</li><li>B</li>" becomes "AB").
 */
final class HtmlText
{
    private const string BLOCK_TAG_PATTERN = '/<\/?(?:address|article|aside|blockquote|br|caption|dd|details|div|dl|dt|figcaption|figure|footer|h[1-6]|header|hr|li|main|nav|ol|p|pre|section|summary|table|tbody|td|tfoot|th|thead|tr|ul)\b[^>]*>/i';

    public static function toPlainText(string $html): string
    {
        $separated = preg_replace(self::BLOCK_TAG_PATTERN, ' ', $html) ?? $html;

        return trim(strip_tags($separated));
    }
}
