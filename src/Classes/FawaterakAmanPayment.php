<?php

namespace Nafezly\Payments\Classes;

class FawaterakAmanPayment extends FawaterakPayment
{
    public function __construct()
    {
        parent::__construct();
        $this->fawaterak_payment_method_id = config('nafezly-payments.FAWATERAK_AMAN_PAYMENT_METHOD_ID', 12);
    }

    public function pay($amount = null, $user_id = null, $user_first_name = null, $user_last_name = null, $user_email = null, $user_phone = null, $source = null): array
    {
        $extraSource = is_array($source) ? $source : [];
        $extraSource = array_merge([
            'payment_method_id' => (int) config('nafezly-payments.FAWATERAK_AMAN_PAYMENT_METHOD_ID', 12),
            'redirectOption' => true,
            'lang' => 'ar',
            'item_name' => 'Payment',
        ], $extraSource);

        return parent::pay($amount, $user_id, $user_first_name, $user_last_name, $user_email, $user_phone, $extraSource);
    }
}
