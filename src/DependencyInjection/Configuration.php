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

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

final class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder(WSCSyliusOrestbidaCookieConsentExtension::ALIAS);
        $root = $treeBuilder->getRootNode();
        $root
            ->children()
                ->booleanNode('enabled')
                    ->info('Turn the banner off when the Sulu website delivers the consent (handover, variant A).')
                    ->defaultTrue()
                ->end()
                ->integerNode('revision')
                    ->info('Raise it when the texts or categories change: visitors are asked again.')
                    ->min(0)
                    ->defaultValue(1)
                ->end()
                ->integerNode('cookie_expires_days')->min(1)->max(730)->defaultValue(365)->end()
                ->scalarNode('privacy_url')->info('Link to the privacy policy (path or URL).')->defaultNull()->end()
                ->scalarNode('imprint_url')->info('Link to the imprint (path or URL).')->defaultNull()->end()
                ->enumNode('layout')->values(['box', 'cloud', 'bar'])->defaultValue('box')->end()
                ->enumNode('position')
                    ->values(['bottom left', 'bottom center', 'bottom right', 'middle center'])
                    ->defaultValue('bottom center')
                ->end()
                ->booleanNode('marketing')
                    ->info('Offer the category marketing. Without it only necessary and analytics are shown.')
                    ->defaultTrue()
                ->end()
            ->end();

        return $treeBuilder;
    }
}
