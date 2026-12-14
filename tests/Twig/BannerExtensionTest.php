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

namespace WSC\SyliusOrestbidaCookieConsentBundle\Tests\Twig;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use WSC\SyliusOrestbidaCookieConsentBundle\Banner\BannerConfig;
use WSC\SyliusOrestbidaCookieConsentBundle\Tests\Support\KeyTranslator;
use WSC\SyliusOrestbidaCookieConsentBundle\Twig\BannerExtension;

final class BannerExtensionTest extends TestCase
{
    private function extension(bool $enabled = true): BannerExtension
    {
        $requests = new RequestStack();
        $request = new Request();
        $request->setLocale('de');
        $requests->push($request);
        $config = new BannerConfig([
            'enabled' => $enabled,
            'revision' => 1,
            'cookie_expires_days' => 365,
            'privacy_url' => null,
            'imprint_url' => null,
            'layout' => 'box',
            'position' => 'bottom center',
            'marketing' => true,
        ], new KeyTranslator());

        return new BannerExtension($config, $requests, new KeyTranslator(), __DIR__ . '/../../src/Resources/public');
    }

    public function testBannerHasNoInlineScriptAndAValidConfigAttribute(): void
    {
        $html = $this->extension()->banner();

        self::assertDoesNotMatchRegularExpression('#<script(?![^>]*\bsrc=)[^>]*>#', $html);
        self::assertSame(1, \preg_match('/data-config="([^"]*)"/', $html, $match));
        $config = \json_decode(\html_entity_decode($match[1], \ENT_QUOTES), true, 512, \JSON_THROW_ON_ERROR);
        self::assertIsArray($config);
        self::assertSame('de', $config['language']);
        self::assertStringContainsString('cookieconsent.umd.js?v=', $html);
        self::assertStringContainsString('defer', $html);
    }

    public function testLibraryScriptComesBeforeTheBannerScript(): void
    {
        $html = $this->extension()->banner();

        self::assertLessThan((int) \strpos($html, 'wsc-sylius-consent.js'), (int) \strpos($html, 'cookieconsent.umd.js'));
    }

    public function testDisabledBannerRendersNothing(): void
    {
        self::assertSame('', $this->extension(false)->banner());
        self::assertSame('', $this->extension(false)->settingsLink());
    }

    public function testSettingsLinkOpensThePreferences(): void
    {
        self::assertStringContainsString('data-cc="show-preferencesModal"', $this->extension()->settingsLink());
    }
}
