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

namespace WSC\SyliusOrestbidaCookieConsentBundle\Twig;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;
use WSC\SyliusOrestbidaCookieConsentBundle\Banner\BannerConfig;

/**
 * wsc_cookie_banner(): script and style tags of the banner. The configuration travels as a data
 * attribute, there is no inline JavaScript (CSP without 'unsafe-inline').
 * wsc_cookie_settings_link(): footer button that reopens the settings (withdrawal).
 */
final class BannerExtension extends AbstractExtension
{
    public const ASSET_PATH = '/bundles/wscsyliusorestbidacookieconsent/';

    public function __construct(
        private readonly BannerConfig $config,
        private readonly RequestStack $requestStack,
        private readonly TranslatorInterface $translator,
        private readonly string $assetDirectory,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('wsc_cookie_banner', $this->banner(...), ['is_safe' => ['html']]),
            new TwigFunction('wsc_cookie_settings_link', $this->settingsLink(...), ['is_safe' => ['html']]),
        ];
    }

    public function banner(): string
    {
        if (!$this->config->isEnabled()) {
            return '';
        }

        $json = \json_encode($this->config->build($this->locale()), \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_UNICODE | \JSON_UNESCAPED_SLASHES);

        return '<link rel="stylesheet" href="' . $this->asset('cookieconsent.css') . '">'
            . '<link rel="stylesheet" href="' . $this->asset('wsc-sylius-consent.css') . '">'
            . '<script defer src="' . $this->asset('cookieconsent.umd.js') . '"></script>'
            . '<script defer src="' . $this->asset('wsc-sylius-consent.js') . '" data-config="' . \htmlspecialchars($json, \ENT_QUOTES) . '"></script>';
    }

    public function settingsLink(): string
    {
        if (!$this->config->isEnabled()) {
            return '';
        }
        $label = $this->translator->trans('link.settings', [], BannerConfig::DOMAIN, $this->locale());

        return '<button type="button" class="wsc-cc-settings-link" data-cc="show-preferencesModal">' . \htmlspecialchars($label, \ENT_QUOTES) . '</button>';
    }

    private function locale(): string
    {
        return $this->requestStack->getCurrentRequest()?->getLocale() ?? 'en';
    }

    private function asset(string $file): string
    {
        $path = $this->assetDirectory . '/' . $file;
        $version = \is_file($path) ? '?v=' . \substr((string) \hash_file('sha256', $path), 0, 10) : '';

        return self::ASSET_PATH . $file . $version;
    }
}
