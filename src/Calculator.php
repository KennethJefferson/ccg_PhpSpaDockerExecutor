<?php
/**
 * Calculator Class
 *
 * A simple calculator class to demonstrate PHP OOP and unit testing.
 * This class provides basic arithmetic operations.
 *
 * @package App
 * @author  DevOps Engineer
 * @license MIT
 */

namespace App;

class Calculator
{
    /**
     * Add two numbers
     *
     * @param float $a First number
     * @param float $b Second number
     * @return float Sum of the two numbers
     */
    public function add(float $a, float $b): float
    {
        return $a + $b;
    }

    /**
     * Subtract two numbers
     *
     * @param float $a First number
     * @param float $b Second number
     * @return float Difference of the two numbers
     */
    public function subtract(float $a, float $b): float
    {
        return $a - $b;
    }

    /**
     * Multiply two numbers
     *
     * @param float $a First number
     * @param float $b Second number
     * @return float Product of the two numbers
     */
    public function multiply(float $a, float $b): float
    {
        return $a * $b;
    }

    /**
     * Divide two numbers
     *
     * @param float $a Dividend
     * @param float $b Divisor
     * @return float Quotient of the division
     * @throws \InvalidArgumentException If divisor is zero
     */
    public function divide(float $a, float $b): float
    {
        if ($b == 0) {
            throw new \InvalidArgumentException('Division by zero is not allowed');
        }
        return $a / $b;
    }

    /**
     * Calculate the modulus of two numbers
     *
     * @param int $a Dividend
     * @param int $b Divisor
     * @return int Remainder of the division
     * @throws \InvalidArgumentException If divisor is zero
     */
    public function modulus(int $a, int $b): int
    {
        if ($b == 0) {
            throw new \InvalidArgumentException('Modulus by zero is not allowed');
        }
        return $a % $b;
    }

    /**
     * Calculate the power of a number
     *
     * @param float $base The base number
     * @param float $exponent The exponent
     * @return float The result of base raised to exponent
     */
    public function power(float $base, float $exponent): float
    {
        return pow($base, $exponent);
    }

    /**
     * Calculate the square root of a number
     *
     * @param float $number The number to calculate square root for
     * @return float The square root of the number
     * @throws \InvalidArgumentException If number is negative
     */
    public function squareRoot(float $number): float
    {
        if ($number < 0) {
            throw new \InvalidArgumentException('Cannot calculate square root of negative number');
        }
        return sqrt($number);
    }

    /**
     * Calculate the average of an array of numbers
     *
     * @param array $numbers Array of numbers
     * @return float The average of the numbers
     * @throws \InvalidArgumentException If array is empty
     */
    public function average(array $numbers): float
    {
        if (empty($numbers)) {
            throw new \InvalidArgumentException('Cannot calculate average of empty array');
        }
        return array_sum($numbers) / count($numbers);
    }

    /**
     * Calculate the factorial of a number
     *
     * @param int $n The number to calculate factorial for
     * @return int The factorial of the number
     * @throws \InvalidArgumentException If number is negative
     */
    public function factorial(int $n): int
    {
        if ($n < 0) {
            throw new \InvalidArgumentException('Cannot calculate factorial of negative number');
        }
        if ($n <= 1) {
            return 1;
        }
        return $n * $this->factorial($n - 1);
    }

    /**
     * Check if a number is prime
     *
     * @param int $n The number to check
     * @return bool True if prime, false otherwise
     */
    public function isPrime(int $n): bool
    {
        if ($n <= 1) {
            return false;
        }
        if ($n <= 3) {
            return true;
        }
        if ($n % 2 == 0 || $n % 3 == 0) {
            return false;
        }
        for ($i = 5; $i * $i <= $n; $i += 6) {
            if ($n % $i == 0 || $n % ($i + 2) == 0) {
                return false;
            }
        }
        return true;
    }
}
