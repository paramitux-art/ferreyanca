<?php

namespace App\Services;

class TaxService
{
    /**
     * Obtiene la tasa de impuesto predeterminada.
     *
     * @return float
     */
    public static function getTaxRate()
    {
        return 0.00; // Tasa del 7%
    }

    /**
     * Calcula el impuesto para un monto dado.
     *
     * @param float $amount
     * @return float
     */
    public static function calculateTax($amount)
    {
        return round($amount * self::getTaxRate(), 2);
    }

    /**
     * Calcula el subtotal, impuesto y total para un producto.
     *
     * @param float $price
     * @param int $quantity
     * @return array
     */
    public static function calculateProductTax($price, $quantity)
    {
        $subtotal = $price * $quantity;
        $tax = self::calculateTax($subtotal);
        return [
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $subtotal + $tax,
        ];
    }
}