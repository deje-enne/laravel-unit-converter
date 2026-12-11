<?php

namespace Tests\Unit;

use App\Services\UnitConverterService;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class UnitConverterServiceTest extends TestCase
{
    private UnitConverterService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new UnitConverterService();
    }

    public static function lengthFactorsProvider(): array
    {
        return [
            'millimeter to meter' => ['mm', 0.001],
            'centimeter to meter' => ['cm', 0.01],
            'meter to meter' => ['m', 1.0],
            'kilometer to meter' => ['km', 1000.0],
            'inch to meter' => ['in', 0.0254],
            'foot to meter' => ['ft', 0.3048],
            'yard to meter' => ['yd', 0.9144],
            'mile to meter' => ['mi', 1609.344],
        ];
    }

    #[DataProvider('lengthFactorsProvider')]
    public function test_all_length_units_convert_accurately_to_meter_and_back(string $unit, float $expectedMeters): void
    {
        $toMeter = $this->service->convert('length', 1.0, $unit, 'm');
        $this->assertEqualsWithDelta($expectedMeters, $toMeter, 1e-12);

        $backToUnit = $this->service->convert('length', $toMeter, 'm', $unit);
        $this->assertEqualsWithDelta(1.0, $backToUnit, 1e-12);
    }

    public static function weightFactorsProvider(): array
    {
        return [
            'milligram to kilogram' => ['mg', 0.000001],
            'gram to kilogram' => ['g', 0.001],
            'kilogram to kilogram' => ['kg', 1.0],
            'ounce to kilogram' => ['oz', 0.028349523125],
            'pound to kilogram' => ['lb', 0.45359237],
        ];
    }

    #[DataProvider('weightFactorsProvider')]
    public function test_all_weight_units_convert_accurately_to_kilogram_and_back(string $unit, float $expectedKilograms): void
    {
        $toKilogram = $this->service->convert('weight', 1.0, $unit, 'kg');
        $this->assertEqualsWithDelta($expectedKilograms, $toKilogram, 1e-12);

        $backToUnit = $this->service->convert('weight', $toKilogram, 'kg', $unit);
        $this->assertEqualsWithDelta(1.0, $backToUnit, 1e-12);
    }

    public function test_bidirectional_cross_unit_conversions_are_consistent(): void
    {
        $inches = $this->service->convert('length', 10.0, 'ft', 'in');
        $this->assertEqualsWithDelta(120.0, $inches, 1e-12);
        $this->assertEqualsWithDelta(10.0, $this->service->convert('length', $inches, 'in', 'ft'), 1e-12);

        $grams = $this->service->convert('weight', 1.0, 'lb', 'g');
        $this->assertEqualsWithDelta(453.59237, $grams, 1e-12);
        $this->assertEqualsWithDelta(1.0, $this->service->convert('weight', $grams, 'g', 'lb'), 1e-12);
    }

    public function test_temperature_conversions_follow_exact_formulas_and_absolute_zero_boundaries(): void
    {
        $this->assertEqualsWithDelta(212.0, $this->service->convert('temperature', 100.0, 'c', 'f'), 1e-12);
        $this->assertEqualsWithDelta(373.15, $this->service->convert('temperature', 100.0, 'c', 'k'), 1e-12);

        $this->assertEqualsWithDelta(-40.0, $this->service->convert('temperature', -40.0, 'c', 'f'), 1e-12);
        $this->assertEqualsWithDelta(-40.0, $this->service->convert('temperature', -40.0, 'f', 'c'), 1e-12);

        $kelvin = $this->service->convert('temperature', 98.6, 'f', 'k');
        $this->assertEqualsWithDelta(310.15, $kelvin, 1e-12);
        $this->assertEqualsWithDelta(98.6, $this->service->convert('temperature', $kelvin, 'k', 'f'), 1e-12);

        $this->assertEqualsWithDelta(0.0, $this->service->convert('temperature', -273.15, 'c', 'k'), 1e-12);
        $this->assertEqualsWithDelta(-459.67, $this->service->convert('temperature', 0.0, 'k', 'f'), 1e-12);
        $this->assertEqualsWithDelta(-273.15, $this->service->convert('temperature', -459.67, 'f', 'c'), 1e-12);
    }

    public function test_converting_identical_units_returns_exact_input_value(): void
    {
        $this->assertSame(42.75, $this->service->convert('length', 42.75, 'yd', 'yd'));
        $this->assertSame(0.0, $this->service->convert('weight', 0.0, 'oz', 'oz'));
        $this->assertSame(-273.15, $this->service->convert('temperature', -273.15, 'c', 'c'));
    }

    public function test_throws_exception_for_unknown_category(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->service->convert('volume', 10.0, 'liter', 'ml');
    }

    public function test_throws_exception_for_unknown_or_mismatched_units(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->service->convert('length', 10.0, 'm', 'kg');
    }

    public function test_internal_precision_is_preserved_separately_from_display_rounding(): void
    {
        $rawResult = $this->service->convert('weight', 1.0, 'oz', 'g');
        $this->assertSame(28.349523125, $rawResult);

        $this->assertSame(28.349523, $this->service->formatResult($rawResult, 6));
        $this->assertSame(28.35, $this->service->formatResult($rawResult, 2));
        $this->assertSame(28.349523125, $rawResult);
    }
}