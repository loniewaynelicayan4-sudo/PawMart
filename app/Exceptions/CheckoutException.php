<?php

namespace App\Exceptions;

use RuntimeException;

/** Thrown when an order can't be completed (empty cart, out of stock, own item...). */
class CheckoutException extends RuntimeException
{
}
