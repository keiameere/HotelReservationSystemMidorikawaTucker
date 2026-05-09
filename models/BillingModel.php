<?php

class BillingModel {

    private static $rates = [
        'Regular'  => 800,
        'De Luxe'  => 1000,
        'Suite'    => 1200,
    ];

    public function calculate($reservation) {
        $dateFrom = new DateTime($reservation['date_from']);
        $dateTo   = new DateTime($reservation['date_to']);
        $days     = max(1, $dateFrom->diff($dateTo)->days);

        $ratePerDay = self::$rates[$reservation['room_type']] ?? 1000;
        $subtotal   = $ratePerDay * $days;

        if ($days >= 6) {
            $discountRate = 0.15;
        } elseif ($days >= 3) {
            $discountRate = 0.10;
        } else {
            $discountRate = 0;
        }

        $discount  = $subtotal * $discountRate;
        $totalBill = $subtotal - $discount;

        return [
            'days'          => $days,
            'rate_per_day'  => $ratePerDay,
            'subtotal'      => $subtotal,
            'discount_rate' => $discountRate,
            'discount'      => $discount,
            'total_bill'    => $totalBill,
        ];
    }
}
