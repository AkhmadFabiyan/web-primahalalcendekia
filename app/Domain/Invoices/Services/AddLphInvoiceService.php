<?php

namespace App\Domain\Invoices\Services;

use LogicException;

/**
 * @deprecated Invoice LPH tidak lagi menggunakan entitas Invoice.
 *             Gunakan App\Domain\Projects\Actions\SaveLphInvoiceAction.
 */
class AddLphInvoiceService
{
    public function execute(mixed ...$arguments): never
    {
        throw new LogicException('Invoice LPH wajib disimpan pada Project melalui SaveLphInvoiceAction.');
    }
}
