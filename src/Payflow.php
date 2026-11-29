<?php
namespace verbb\payflow;

use verbb\payflow\gateways\Payflow as PayflowGateway;

use Craft;
use craft\base\Plugin;
use craft\events\RegisterComponentTypesEvent;

use craft\commerce\Plugin as Commerce;
use craft\commerce\omnipay\events\SendPaymentRequestEvent;
use craft\commerce\services\Gateways;

use yii\base\Event;

class Payflow extends Plugin
{
    // Public Properties
    // =========================================================================

    public $schemaVersion = '1.0.0';


    // Public Methods
    // =========================================================================

    public function init()
    {
        parent::init();

        Event::on(Gateways::class, Gateways::EVENT_REGISTER_GATEWAY_TYPES, function(RegisterComponentTypesEvent $event) {
            $event->types[] = PayflowGateway::class;
        });

        // Payflow card-creation, capture and refund requests omit their currency, so add one when it's missing.
        // Sale and authorization requests already contain the currency paired with their amount and must remain unchanged.
        Event::on(PayflowGateway::class, PayflowGateway::EVENT_BEFORE_SEND_PAYMENT_REQUEST, function(SendPaymentRequestEvent $event) {
            if (!is_array($event->requestData) || !empty($event->requestData['CURRENCY'])) {
                return;
            }

            $currency = null;

            // Card creation has always used the primary currency. Captures and refunds use their transaction's currency,
            // so the currency matches the amount being captured or refunded.
            if (($event->requestData['TRXTYPE'] ?? null) !== 'L' && $event->sender instanceof PayflowGateway) {
                $currency = $event->sender->getSendingCurrency();
            }

            $event->modifiedRequestData = $event->requestData;
            $event->modifiedRequestData['CURRENCY'] = $currency ?: Commerce::getInstance()->getPaymentCurrencies()->getPrimaryPaymentCurrencyIso();
        });
    }
}
