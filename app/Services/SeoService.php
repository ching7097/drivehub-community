<?php

declare(strict_types=1);

final class SeoService
{
    /**
     * @return array{title:string,description:string,canonical:string,og:array<string,string>,jsonLd:?array<string,mixed>}
     */
    public static function forPost(array $post): array
    {
        $suffix = SiteSetting::get('meta_title_suffix', ' | DriveHub');
        $title = $post['title'] . ($suffix ?? '');
        $desc = self::clip(strip_tags($post['content']), 155);
        $url = post_url((int) $post['id'], (string) $post['slug']);
        $ogImage = SiteSetting::get('og_image', '');
        $og = [
            'og:title' => $post['title'],
            'og:description' => $desc,
            'og:type' => 'article',
            'og:url' => $url,
        ];
        if ($ogImage) {
            $og['og:image'] = $ogImage;
        }
        $jsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'DiscussionForumPosting',
            'headline' => $post['title'],
            'articleBody' => self::clip(strip_tags($post['content']), 8000),
            'datePublished' => date('c', strtotime($post['created_at'])),
            'dateModified' => date('c', strtotime($post['updated_at'])),
            'url' => $url,
            'author' => [
                '@type' => 'Person',
                'name' => !empty($post['is_anonymous']) ? 'Anonymous' : ($post['author_nickname'] ?? 'Member'),
            ],
            'interactionStatistic' => [
                '@type' => 'InteractionCounter',
                'interactionType' => 'https://schema.org/CommentAction',
                'userInteractionCount' => (int) $post['comment_count'],
            ],
        ];
        return [
            'title' => $title,
            'description' => $desc,
            'canonical' => $url,
            'og' => $og,
            'jsonLd' => $jsonLd,
        ];
    }

    /**
     * @return array{title:string,description:string,canonical:string,og:array<string,string>,jsonLd:?array<string,mixed>}
     */
    public static function forHome(): array
    {
        $suffix = SiteSetting::get('meta_title_suffix', ' | DriveHub');
        $desc = SiteSetting::get(
            'meta_description_default',
            'DriveHub — real automotive community: maintenance costs, EV winter issues, dashcam stories, used car scams, and daily hot debates.'
        );
        $title = APP_NAME . ($suffix ?? '');
        $url = BASE_URL . '/index.php';
        $ogImage = SiteSetting::get('og_image', '');
        $og = [
            'og:title' => APP_NAME,
            'og:description' => $desc ?? '',
            'og:type' => 'website',
            'og:url' => $url,
        ];
        if ($ogImage) {
            $og['og:image'] = $ogImage;
        }
        $jsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => APP_NAME,
            'url' => BASE_URL . '/',
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => BASE_URL . '/search.php?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
        return [
            'title' => $title,
            'description' => $desc ?? '',
            'canonical' => $url,
            'og' => $og,
            'jsonLd' => $jsonLd,
        ];
    }

    /**
     * Brand / topic hub landing (scalable SEO silos).
     *
     * @return array{title:string,description:string,canonical:string,og:array<string,string>,jsonLd:?array<string,mixed>}
     */
    public static function forHub(string $pageTitle, string $description, string $canonicalUrl, string $displayName): array
    {
        $suffix = SiteSetting::get('meta_title_suffix', ' | DriveHub');
        $title = $pageTitle . ($suffix ?? '');
        $desc = self::clip($description, 158);
        $ogImage = SiteSetting::get('og_image', '');
        $og = [
            'og:title' => $pageTitle,
            'og:description' => $desc,
            'og:type' => 'website',
            'og:url' => $canonicalUrl,
        ];
        if ($ogImage) {
            $og['og:image'] = $ogImage;
        }
        $jsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $displayName,
            'description' => $desc,
            'url' => $canonicalUrl,
        ];
        return [
            'title' => $title,
            'description' => $desc,
            'canonical' => $canonicalUrl,
            'og' => $og,
            'jsonLd' => $jsonLd,
        ];
    }

    /**
     * @param array{title:string,description:string,canonical:string,og:array<string,string>,jsonLd:?array<string,mixed>} $seo
     */
    public static function renderHead(array $seo): void
    {
        echo '<title>' . e($seo['title']) . "</title>\n";
        echo '<meta name="description" content="' . e($seo['description']) . "\">\n";
        echo '<link rel="canonical" href="' . e($seo['canonical']) . "\">\n";
        foreach ($seo['og'] as $prop => $val) {
            echo '<meta property="' . e($prop) . '" content="' . e($val) . "\">\n";
        }
        if (!empty($seo['jsonLd'])) {
            echo '<script type="application/ld+json">' . json_encode(
                $seo['jsonLd'],
                JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
            ) . "</script>\n";
        }
    }

    private static function clip(string $text, int $len): string
    {
        $t = trim(preg_replace('/\s+/', ' ', $text) ?? '');
        if (function_exists('mb_strlen') && function_exists('mb_substr')) {
            if (mb_strlen($t) <= $len) {
                return $t;
            }
            return rtrim(mb_substr($t, 0, $len - 1)) . '…';
        }
        if (strlen($t) <= $len) {
            return $t;
        }
        return rtrim(substr($t, 0, $len - 1)) . '…';
    }
}
