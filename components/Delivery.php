<?php

namespace app\components;

/**
 * Delivery pricing shown to customers.
 *
 * Chișinău delivery costs a flat fee and is free from FREE_FROM MDL.
 * Delivery outside Chișinău is priced by phone.
 */
final class Delivery
{
    public const CHISINAU_FEE = 100;
    public const FREE_FROM = 500;

    public static function isFree(float $amount): bool
    {
        return $amount >= self::FREE_FROM;
    }

    /** Fee for home delivery in Chișinău for the given products subtotal. */
    public static function chisinauFee(float $subtotal): int
    {
        return self::isFree($subtotal) ? 0 : self::CHISINAU_FEE;
    }
}
