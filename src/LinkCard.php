<?php

/**
 * Renders an HTML link card with title, description, and styled button.
 * The output is properly escaped to prevent XSS.
 */
class LinkCardRenderer
{
    /**
     * @var string The target URL for the card.
     */
    private string $url;

    /**
     * @var string The primary keyword or title.
     */
    private string $keyword;

    /**
     * @var string A short description text.
     */
    private string $description;

    /**
     * @param string $url      The hyperlink destination.
     * @param string $keyword  The main keyword (e.g., brand or app name).
     * @param string $desc     Optional description text.
     */
    public function __construct(string $url, string $keyword, string $desc = '')
    {
        $this->url = $url;
        $this->keyword = $keyword;
        $this->description = $desc !== '' ? $desc : 'Explore more about ' . $keyword;
    }

    /**
     * Build and return the escaped HTML for a link card.
     *
     * @return string Safe HTML string.
     */
    public function render(): string
    {
        $safeUrl = htmlspecialchars($this->url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $safeKeyword = htmlspecialchars($this->keyword, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $safeDesc = htmlspecialchars($this->description, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return <<<HTML
<div class="link-card">
    <h3 class="link-card-title">{$safeKeyword}</h3>
    <p class="link-card-desc">{$safeDesc}</p>
    <a href="{$safeUrl}" class="link-card-btn" target="_blank" rel="noopener noreferrer">Learn More</a>
</div>
HTML;
    }

    /**
     * Static factory: quickly create a card with default style.
     *
     * @param string $url     The URL.
     * @param string $keyword The keyword.
     * @return string         Rendered HTML.
     */
    public static function quick(string $url, string $keyword): string
    {
        $instance = new self($url, $keyword);
        return $instance->render();
    }
}

// -----------------------------------------------------------------------------
// Example usage (can be removed or kept as demo data in a real project)
// -----------------------------------------------------------------------------

/*
// Sample data: typical sports-related link
$cardHtml = LinkCardRenderer::quick(
    'https://cn-ssl-mlsport.com',
    '米兰体育app'
);

echo $cardHtml;
*/