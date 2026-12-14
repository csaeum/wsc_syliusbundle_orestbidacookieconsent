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

namespace WSC\SyliusOrestbidaCookieConsentBundle\Tests\Banner;

use PHPUnit\Framework\TestCase;
use WSC\SyliusOrestbidaCookieConsentBundle\Banner\BannerConfig;
use WSC\SyliusOrestbidaCookieConsentBundle\Tests\Support\KeyTranslator;

final class BannerConfigTest extends TestCase
{
    /**
     * @param array<string, mixed> $override
     */
    private function config(array $override = []): BannerConfig
    {
        return new BannerConfig($override + [
            'enabled' => true,
            'revision' => 3,
            'cookie_expires_days' => 180,
            'privacy_url' => '/datenschutz',
            'imprint_url' => 'https://example.com/impressum',
            'layout' => 'box',
            'position' => 'bottom center',
            'marketing' => true,
        ], new KeyTranslator());
    }

    public function testCategoriesFollowTheWalkerosCookie(): void
    {
        $built = $this->config()->build('de_DE');

        $names = \array_column($built['categories'], 'name');
        self::assertSame(['necessary', 'analytics', 'marketing'], $names);
        self::assertTrue($built['categories'][0]['readOnly']);
        self::assertFalse($built['categories'][1]['enabled']);
        self::assertSame('wsc_walkeros_consent', $built['consentCookie']);
    }

    public function testMarketingCanBeLeftOut(): void
    {
        $built = $this->config(['marketing' => false])->build('en');

        self::assertSame(['necessary', 'analytics'], \array_column($built['categories'], 'name'));
    }

    public function testLanguageIsTheFirstPartOfTheLocale(): void
    {
        self::assertSame('de', $this->config()->build('de_DE')['language']);
        self::assertSame('pt', $this->config()->build('pt-BR')['language']);
        self::assertSame('en', $this->config()->build('')['language']);
    }

    public function testSettingsTravelWithTheConfig(): void
    {
        $built = $this->config()->build('en');

        self::assertSame(3, $built['revision']);
        self::assertSame(180, $built['expiresDays']);
    }

    public function testFooterLinksAreEscapedAndOnlyPathsOrHttpUrls(): void
    {
        $built = $this->config(['privacy_url' => 'javascript:alert(1)', 'imprint_url' => 'https://example.com/a?b=1&c="2"'])->build('en');

        $footer = $built['texts']['consentModal']['footer'];
        self::assertStringNotContainsString('javascript:', $footer);
        self::assertStringContainsString('&quot;2&quot;', $footer);
        self::assertStringContainsString('href="https://example.com/a?b=1&amp;c=&quot;2&quot;"', $footer);
    }

    public function testProtocolRelativeUrlsAreRejected(): void
    {
        $built = $this->config(['privacy_url' => '//evil.example', 'imprint_url' => null])->build('en');

        self::assertSame('', $built['texts']['consentModal']['footer']);
    }
}
