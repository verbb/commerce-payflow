<?php
namespace verbb\payflow\models;

use craft\commerce\models\payments\CreditCardPaymentForm;
use craft\commerce\models\PaymentSource;

class PayflowPaymentForm extends CreditCardPaymentForm
{
    // Properties
    // =========================================================================

    /**
     * Stored outside the model attributes so request mass assignment cannot provide payment authority.
     * Untyped to keep PHP 7.2 support.
     */
    private $_cardReference;


    // Public Methods
    // =========================================================================

    public function getCardReference(): ?string
    {
        return $this->_cardReference;
    }

    public function populateFromPaymentSource(PaymentSource $paymentSource)
    {
        $this->_cardReference = $paymentSource->token;
    }

    public function rules(): array
    {
        if (empty($this->_cardReference)) {
            return parent::rules();
        }

        return [];
    }
}
