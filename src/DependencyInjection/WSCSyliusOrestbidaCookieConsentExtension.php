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

namespace WSC\SyliusOrestbidaCookieConsentBundle\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

final class WSCSyliusOrestbidaCookieConsentExtension extends Extension implements PrependExtensionInterface
{
    public const ALIAS = 'wsc_sylius_orestbida_cookie_consent';

    public function getAlias(): string
    {
        return self::ALIAS;
    }

    /**
     * Puts the banner into the storefront layout (Twig Hooks), no template override needed.
     */
    public function prepend(ContainerBuilder $container): void
    {
        $container->prependExtensionConfig('sylius_twig_hooks', [
            'hooks' => [
                'sylius_shop.base#javascripts' => [
                    'wsc_orestbida_banner' => [
                        'template' => '@WSCSyliusOrestbidaCookieConsent/banner.html.twig',
                        // before the walkerOS loader (-100), so the cookie is current when it reads it
                        'priority' => 100,
                    ],
                ],
                'sylius_shop.base.footer.content' => [
                    'wsc_orestbida_settings' => [
                        'template' => '@WSCSyliusOrestbidaCookieConsent/settings_link.html.twig',
                        'priority' => -90,
                    ],
                ],
            ],
        ]);
    }

    /**
     * @param array<array<mixed>> $configs
     */
    public function load(array $configs, ContainerBuilder $container): void
    {
        $config = $this->processConfiguration(new Configuration(), $configs);

        $container->setParameter(self::ALIAS . '.settings', $config);

        $loader = new YamlFileLoader($container, new FileLocator(__DIR__ . '/../Resources/config'));
        $loader->load('services.yaml');
    }
}
