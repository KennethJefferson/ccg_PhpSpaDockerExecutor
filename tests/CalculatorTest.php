<?php
/**
 * Calculator Test Class
 *
 * PHPUnit tests for the Calculator class.
 * Demonstrates unit testing best practices.
 *
 * @package Tests
 * @author  DevOps Engineer
 * @license MIT
 */

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Calculator;

class CalculatorTest extends TestCase
{
    private Calculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new Calculator();
    }

    // Addition Tests
    public function testAddPositiveNumbers(): void
    {
        $result = $this->calculator->add(5, 3);
        $this->assertEquals(8, $result);
    }

    public function testAddNegativeNumbers(): void
    {
        $result = $this->calculator->add(-5, -3);
        $this->assertEquals(-8, $result);
    }

    public function testAddMixedNumbers(): void
    {
        $result = $this->calculator->add(-5, 10);
        $this->assertEquals(5, $result);
    }

    public function testAddWithZero(): void
    {
        $result = $this->calculator->add(5, 0);
        $this->assertEquals(5, $result);
    }

    public function testAddFloatNumbers(): void
    {
        $result = $this->calculator->add(2.5, 3.5);
        $this->assertEquals(6.0, $result);
    }

    // Subtraction Tests
    public function testSubtractPositiveNumbers(): void
    {
        $result = $this->calculator->subtract(10, 4);
        $this->assertEquals(6, $result);
    }

    public function testSubtractNegativeResult(): void
    {
        $result = $this->calculator->subtract(4, 10);
        $this->assertEquals(-6, $result);
    }

    public function testSubtractWithZero(): void
    {
        $result = $this->calculator->subtract(5, 0);
        $this->assertEquals(5, $result);
    }

    // Multiplication Tests
    public function testMultiplyPositiveNumbers(): void
    {
        $result = $this->calculator->multiply(6, 7);
        $this->assertEquals(42, $result);
    }

    public function testMultiplyWithZero(): void
    {
        $result = $this->calculator->multiply(100, 0);
        $this->assertEquals(0, $result);
    }

    public function testMultiplyNegativeNumbers(): void
    {
        $result = $this->calculator->multiply(-4, -5);
        $this->assertEquals(20, $result);
    }

    public function testMultiplyMixedNumbers(): void
    {
        $result = $this->calculator->multiply(-4, 5);
        $this->assertEquals(-20, $result);
    }

    // Division Tests
    public function testDividePositiveNumbers(): void
    {
        $result = $this->calculator->divide(20, 4);
        $this->assertEquals(5, $result);
    }

    public function testDivideWithFloat(): void
    {
        $result = $this->calculator->divide(10, 4);
        $this->assertEquals(2.5, $result);
    }

    public function testDivideByZeroThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Division by zero is not allowed');
        $this->calculator->divide(10, 0);
    }

    // Modulus Tests
    public function testModulusPositiveNumbers(): void
    {
        $result = $this->calculator->modulus(17, 5);
        $this->assertEquals(2, $result);
    }

    public function testModulusNoRemainder(): void
    {
        $result = $this->calculator->modulus(20, 5);
        $this->assertEquals(0, $result);
    }

    public function testModulusByZeroThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->calculator->modulus(10, 0);
    }

    // Power Tests
    public function testPowerPositiveExponent(): void
    {
        $result = $this->calculator->power(2, 3);
        $this->assertEquals(8, $result);
    }

    public function testPowerZeroExponent(): void
    {
        $result = $this->calculator->power(5, 0);
        $this->assertEquals(1, $result);
    }

    public function testPowerNegativeExponent(): void
    {
        $result = $this->calculator->power(2, -1);
        $this->assertEquals(0.5, $result);
    }

    // Square Root Tests
    public function testSquareRootPerfectSquare(): void
    {
        $result = $this->calculator->squareRoot(16);
        $this->assertEquals(4, $result);
    }

    public function testSquareRootNonPerfectSquare(): void
    {
        $result = $this->calculator->squareRoot(2);
        $this->assertEqualsWithDelta(1.414, $result, 0.001);
    }

    public function testSquareRootOfZero(): void
    {
        $result = $this->calculator->squareRoot(0);
        $this->assertEquals(0, $result);
    }

    public function testSquareRootNegativeThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->calculator->squareRoot(-4);
    }

    // Average Tests
    public function testAveragePositiveNumbers(): void
    {
        $result = $this->calculator->average([2, 4, 6, 8]);
        $this->assertEquals(5, $result);
    }

    public function testAverageSingleNumber(): void
    {
        $result = $this->calculator->average([10]);
        $this->assertEquals(10, $result);
    }

    public function testAverageEmptyArrayThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->calculator->average([]);
    }

    // Factorial Tests
    public function testFactorialZero(): void
    {
        $result = $this->calculator->factorial(0);
        $this->assertEquals(1, $result);
    }

    public function testFactorialOne(): void
    {
        $result = $this->calculator->factorial(1);
        $this->assertEquals(1, $result);
    }

    public function testFactorialFive(): void
    {
        $result = $this->calculator->factorial(5);
        $this->assertEquals(120, $result);
    }

    public function testFactorialNegativeThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->calculator->factorial(-1);
    }

    // Prime Number Tests
    public function testIsPrimeTwo(): void
    {
        $this->assertTrue($this->calculator->isPrime(2));
    }

    public function testIsPrimeThree(): void
    {
        $this->assertTrue($this->calculator->isPrime(3));
    }

    public function testIsPrimeLargePrime(): void
    {
        $this->assertTrue($this->calculator->isPrime(97));
    }

    public function testIsNotPrime(): void
    {
        $this->assertFalse($this->calculator->isPrime(4));
    }

    public function testIsNotPrimeOne(): void
    {
        $this->assertFalse($this->calculator->isPrime(1));
    }

    public function testIsNotPrimeZero(): void
    {
        $this->assertFalse($this->calculator->isPrime(0));
    }

    public function testIsNotPrimeNegative(): void
    {
        $this->assertFalse($this->calculator->isPrime(-5));
    }
}
