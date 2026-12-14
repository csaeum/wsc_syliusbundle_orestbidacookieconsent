<?php

declare(strict_types=1);

/*
 * This file is part of WSC Sylius Orestbida Cookie Consent Bundle.
 *
 * (c) Christian Säum <Christian.Saeum@Web-SEO-Consulting.eu> - Web-SEO-Consulting.eu
 *
 * This source file is subject to the GNU Affero General Public License v3
 * that is bundled with this source code in the file LICENSE.
 */

namespace WSC\SyliusOrestbidaCookieConsentBundle\Banner;

use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Builds the configuration the banner script receives as JSON (data attribute, no inline JavaScript).
 * Texts come from the translation domain WSCSyliusOrestbidaCookieConsent in the locale of the page.
 */
final class BannerConfig
{
    public const DOMAIN = 'WSCSyliusOrestbidaCookieConsent';

    /** Cookie the WSC walkerOS bundle reads: "a1m0" = analytics yes, marketing no. */
    public const CONSENT_COOKIE = 'wsc_walkeros_consent';

    /**
     * @param array{enabled: bool, revision: int, cookie_expires_days: int, privacy_url: ?string, imprint_url: ?string, layout: string, position: string, marketing: bool} $settings
     */
    public function __construct(
        private readonly array $settings,
        private readonly TranslatorInterface $translator,
    ) {
    }

    public function isEnabled(): bool
    {
        return $this->settings['enabled'];
    }

    /**
     * @return array<string, mixed>
     */
    public function build(string $locale): array
    {
        $language = $this->language($locale);
        $categories = [
            $this->category('necessary', true, true),
            $this->category('analytics', false, false),
        ];
        if ($this->settings['marketing']) {
            $categories[] = $this->category('marketing', false, false);
        }

        return [
            'language' => $language,
            'revision' => $this->settings['revision'],
            'consentCookie' => self::CONSENT_COOKIE,
            'expiresDays' => $this->settings['cookie_expires_days'],
            'layout' => $this->settings['layout'],
            'position' => $this->settings['position'],
            'texts' => [
                'consentModal' => [
                    'title' => $this->t('consent.title', $locale),
                    'description' => $this->t('consent.description', $locale),
                    'acceptAll' => $this->t('consent.accept_all', $locale),
                    'acceptNecessary' => $this->t('consent.accept_necessary', $locale),
                    'showPreferences' => $this->t('consent.show_preferences', $locale),
                    'footer' => $this->footer($locale),
                ],
                'preferencesModal' => [
                    'title' => $this->t('preferences.title', $locale),
                    'acceptAll' => $this->t('consent.accept_all', $locale),
                    'acceptNecessary' => $this->t('consent.accept_necessary', $locale),
                    'save' => $this->t('preferences.save', $locale),
                    'close' => $this->t('preferences.close', $locale),
                    'intro' => $this->t('preferences.intro', $locale),
                ],
            ],
            'categories' => \array_map(
                fn (array $category): array => $category + [
                    'title' => $this->t('category.' . $category['name'] . '.title', $locale),
                    'description' => $this->t('category.' . $category['name'] . '.description', $locale),
                ],
                $categories,
            ),
        ];
    }

    private function language(string $locale): string
    {
        $language = \strtolower(\explode('_', \str_replace('-', '_', $locale))[0]);

        return '' === $language ? 'en' : $language;
    }

    /**
     * @return array{name: string, enabled: bool, readOnly: bool}
     */
    private function category(string $name, bool $enabled, bool $readOnly): array
    {
        return ['name' => $name, 'enabled' => $enabled, 'readOnly' => $readOnly];
    }

    private function t(string $key, string $locale): string
    {
        return $this->translator->trans($key, [], self::DOMAIN, $locale);
    }

    private function footer(string $locale): string
    {
        $links = [];
        foreach (['privacy_url' => 'link.privacy', 'imprint_url' => 'link.imprint'] as $setting => $key) {
            $url = $this->safeUrl($this->settings[$setting]);
            if (null !== $url) {
                $links[] = '<a href="' . \htmlspecialchars($url, \ENT_QUOTES) . '">' . \htmlspecialchars($this->t($key, $locale), \ENT_QUOTES) . '</a>';
            }
        }

        return \implode(' ', $links);
    }

    /** Only paths and http(s) addresses end up in a link. */
    private function safeUrl(?string $url): ?string
    {
        if (null === $url || '' === \trim($url)) {
            return null;
        }
        $url = \trim($url);
        if (\str_starts_with($url, '/') && !\str_starts_with($url, '//')) {
            return $url;
        }

        return 1 === \preg_match('#^https?://#i', $url) ? $url : null;
    }
}
