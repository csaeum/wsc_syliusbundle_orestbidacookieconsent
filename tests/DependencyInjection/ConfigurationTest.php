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

namespace WSC\SyliusOrestbidaCookieConsentBundle\Tests\DependencyInjection;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\Config\Definition\Processor;
use WSC\SyliusOrestbidaCookieConsentBundle\DependencyInjection\Configuration;

final class ConfigurationTest extends TestCase
{
    public function testDefaults(): void
    {
        $config = (new Processor())->processConfiguration(new Configuration(), []);

        self::assertTrue($config['enabled']);
        self::assertSame(1, $config['revision']);
        self::assertSame(365, $config['cookie_expires_days']);
        self::assertSame('bottom center', $config['position']);
        self::assertTrue($config['marketing']);
        self::assertNull($config['privacy_url']);
    }

    public function testUnknownPositionIsRejected(): void
    {
        $this->expectException(InvalidConfigurationException::class);

        (new Processor())->processConfiguration(new Configuration(), [['position' => 'top left']]);
    }
}
