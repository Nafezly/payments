<?php

namespace Nafezly\Payments\Classes;

class FawaterakWalletPayment extends FawaterakPayment
{
    public function __construct()
    {
        parent::__construct();
        $this->fawaterak_payment_method_id = config('nafezly-payments.FAWATERAK_WALLET_PAYMENT_METHOD_ID', 4);
    }

    public function pay($amount = null, $user_id = null, $user_first_name = null, $user_last_name = null, $user_email = null, $user_phone = null, $source = null): array
    {
        $extraSource = is_array($source) ? $source : [];
        $extraSource = array_merge([
            'payment_method_id' => (int) config('nafezly-payments.FAWATERAK_WALLET_PAYMENT_METHOD_ID', 4),
            'redirectOption' => true,
            'lang' => 'ar',
            'item_name' => 'Payment',
            // Vodafone Cash / Orange / Etisalat / bank wallets
            'use_phone_as_mobile_wallet' => true,
        ], $extraSource);

        $this->setPassedVariablesToGlobal($amount, $user_id, $user_first_name, $user_last_name, $user_email, $user_phone, $extraSource);
        $this->checkRequiredFields(['amount', 'user_first_name', 'user_last_name', 'user_phone'], 'FawaterakWallet');

        return parent::pay($amount, $user_id, $user_first_name, $user_last_name, $user_email, $user_phone, $extraSource);
    }
}
