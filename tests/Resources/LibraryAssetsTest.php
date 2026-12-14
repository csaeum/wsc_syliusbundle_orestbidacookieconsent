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

namespace WSC\SyliusOrestbidaCookieConsentBundle\Tests\Resources;

use PHPUnit\Framework\TestCase;

/**
 * The library files are the unchanged dist files of vanilla-cookieconsent. A mismatch means the files
 * were edited or replaced without updating this test and README-Orestbida-Update.md.
 */
final class LibraryAssetsTest extends TestCase
{
    private const DIRECTORY = __DIR__ . '/../../src/Resources/public/';

    public function testLibraryVersionAndChecksums(): void
    {
        $script = (string) \file_get_contents(self::DIRECTORY . 'cookieconsent.umd.js');
        self::assertStringContainsString('CookieConsent 3.3.1', $script);
        self::assertSame('9065492943f99f81dc3cc608add22155f41c80bf05acf2b754db498df96dfc8d', \hash('sha256', $script));
        self::assertSame('1a9c7616ef583089ba3ea79a645a26aff9fd6050a9ec1c6028b91662979bb73d', \hash_file('sha256', self::DIRECTORY . 'cookieconsent.css'));
    }

    public function testBannerScriptKeepsTheCookieContractOfTheWalkerosLoader(): void
    {
        $script = (string) \file_get_contents(self::DIRECTORY . 'wsc-sylius-consent.js');

        self::assertStringContainsString("'a' + (list.indexOf('analytics')", $script);
        self::assertDoesNotMatchRegularExpression('/\beval\(|innerHTML|document\.write/', $script);
    }
}
