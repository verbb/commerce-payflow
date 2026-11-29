<?php
namespace verbb\payflow;

use verbb\payflow\gateways\Payflow as PayflowGateway;

use Craft;
use craft\base\Model;
use craft\base\Plugin;
use craft\events\RegisterComponentTypesEvent;

use craft\commerce\Plugin as Commerce;
use craft\commerce\omnipay\events\SendPaymentRequestEvent;
use craft\commerce\services\Gateways;

use yii\base\Event;

class Payflow extends Plugin
{
    // Properties
    // =========================================================================

    public string $schemaVersion = '1.0.0';


    // Public Methods
    // =========================================================================

    public function init(): void
    {
        parent::init();

        Event::on(Gateways::class, Gateways::EVENT_REGISTER_GATEWAY_TYPES, function(RegisterComponentTypesEvent $event) {
            $event->types[] = PayflowGateway::class;
        });

        // Payflow card-creation, capture and refund requests omit their currency, but sale and authorization requests
        // already contain the currency paired with their amount and must remain unchanged.
        Event::on(PayflowGateway::class, PayflowGateway::EVENT_BEFORE_SEND_PAYMENT_REQUEST, function(SendPaymentRequestEvent $event) {
            $type = is_array($event->requestData) ? ($event->requestData['TRXTYPE'] ?? null) : null;

            if (!in_array($type, ['L', 'D', 'C'], true) || array_key_exists('CURRENCY', $event->requestData)) {
                return;
            }

            $currency = null;

            // Captures and refunds use the currency of the transaction they act on.
            if ($type !== 'L' && $event->sender instanceof PayflowGateway) {
                $currency = $event->sender->getReferenceCurrency();
            }

            $event->modifiedRequestData = $event->requestData;
            $event->modifiedRequestData['CURRENCY'] = $currency ?: Commerce::getInstance()->getPaymentCurrencies()->getPrimaryPaymentCurrencyIso();
        });
    }
}
