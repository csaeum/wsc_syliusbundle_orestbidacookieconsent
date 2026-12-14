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

namespace WSC\SyliusOrestbidaCookieConsentBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;
use WSC\SyliusOrestbidaCookieConsentBundle\DependencyInjection\WSCSyliusOrestbidaCookieConsentExtension;

/**
 * Cookie banner for the Sylius storefront (Orest Bida cookieconsent v3). Writes the cookie
 * wsc_walkeros_consent in the format of the WSC walkerOS bundle.
 */
final class WSCSyliusOrestbidaCookieConsentBundle extends Bundle
{
    public function getPath(): string
    {
        return __DIR__;
    }

    public function getContainerExtension(): WSCSyliusOrestbidaCookieConsentExtension
    {
        return new WSCSyliusOrestbidaCookieConsentExtension();
    }
}
