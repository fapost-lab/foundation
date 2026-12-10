<?php

declare(strict_types=1);

namespace Fapost\Foundation\Tenancy\Contracts;

/**
 * Where a tenant's administrators request and download an export of the workspace's data.
 *
 * Implemented by Core. A package uses it only to point people at that page, for example in a notice that the
 * workspace is about to be deleted; it can neither start an export nor see one.
 *
 * An implementation may return the export page's URL on the tenant's own host, or null when the installation offers
 * no export or does not know the tenant. It must answer without side effects and without starting an export, and be
 * cheap enough to call once per tenant in a mail run. It must not return a link to the file itself or any signed or
 * tokenised download URL, a URL on another host, or anything that reveals whether an export exists. The URL may go
 * into mail to an address that is not an administrator: only the tenant's administrators, signed in on their host,
 * may reach the data.
 *
 * A caller treats a missing interface, a missing binding or an exception as "no export offered", and never stores
 * the URL.
 *
 * @experimental
 */
interface TenantDataExportInterface
{
    /**
     * Absolute URL of the export page on the tenant's host; null when this installation offers no export for it.
     *
     * @param  string  $tenantId  tenant ULID in its lowercase RFC 4122 form
     */
    public function pageUrl(string $tenantId): ?string;
}
