<?php

/**
 * This file is part of the Spryker Commerce OS.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Zed\Customer;

use Spryker\Zed\Customer\CustomerConfig as SprykerCustomerConfig;

class CustomerConfig extends SprykerCustomerConfig
{
    protected const PASSWORD_RESET_EXPIRATION_IS_ENABLED = true;

    protected const MIN_LENGTH_CUSTOMER_PASSWORD = 12;

    protected const MAX_LENGTH_CUSTOMER_PASSWORD = 128;

    protected const IS_CUSTOMER_EMAIL_VALIDATION_CASE_SENSITIVE = true;

    /**
     * {@inheritDoc}
     *
     * @return array<string>
     */
    #[\Override]
    public function getCustomerPasswordAllowList(): array
    {
        return [
            'change123',
        ];
    }

    /**
     * {@inheritDoc}
     *
     * @return array<string>
     */
    #[\Override]
    public function getCustomerPasswordDenyList(): array
    {
        return [
            'qwerty',
        ];
    }

    /**
     * {@inheritDoc}
     *
     * @return bool
     */
    #[\Override]
    public function isRestorePasswordValidationEnabled(): bool
    {
        return true;
    }

    /**
     * {@inheritDoc}
     *
     * @return string
     */
    #[\Override]
    public function getCustomerPasswordCharacterSet(): string
    {
        return "/^(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z])(?=.*[*.!@#$%^&(){}:;\[\]<>,.?\/~_+\-=|])[a-zA-Z0-9*.!@#$%^& (){}:;\[\]<>,.?\/~_+\-=|]*$/";
    }

    /**
     * {@inheritDoc}
     *
     * @return int|null
     */
    #[\Override]
    public function getCustomerPasswordSequenceLimit(): ?int
    {
        return 3;
    }

    /**
     * {@inheritDoc}
     *
     * @return array<string>
     */
    #[\Override]
    public function getCustomerDetailExternalBlocksUrls()
    {
        return [
            'sales' => '/sales/customer/customer-orders',
            'notes' => '/customer-note-gui/index/index',
        ] + parent::getCustomerDetailExternalBlocksUrls();
    }

    /**
     * {@inheritDoc}
     *
     * @return bool
     */
    #[\Override]
    public function isDoubleOptInEnabled(): bool
    {
        return true;
    }

    /**
     * {@inheritDoc}
     *
     * @return string|null
     */
    #[\Override]
    public function getCustomerSequenceNumberPrefix(): ?string
    {
        return 'customer';
    }
}
