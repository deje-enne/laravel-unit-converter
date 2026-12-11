<?php

namespace App\Services;

use InvalidArgumentException;

class UnitConverterService
{
    public const CATEGORIES = [
        'length',
        'weight',
        'temperature',
    ];

    private const LENGTH_UNITS = [
        'mm' => 0.001,
        'cm' => 0.01,
        'm' => 1.0,
        'km' => 1000.0,
        'in' => 0.0254,
        'ft' => 0.3048,
        'yd' => 0.9144,
        'mi' => 1609.344,
    ];

    private const WEIGHT_UNITS = [
        'mg' => 0.000001,
        'g' => 0.001,
        'kg' => 1.0,
        'oz' => 0.028349523125,
        'lb' => 0.45359237,
    ];

    private const TEMPERATURE_UNITS = [
        'c',
        'f',
        'k',
    ];

    public function getSupportedCategories(): array
    {
        return [
            'length' => array_keys(self::LENGTH_UNITS),
            'weight' => array_keys(self::WEIGHT_UNITS),
            'temperature' => self::TEMPERATURE_UNITS,
        ];
    }

    public function convert(string $category, float $value, string $fromUnit, string $toUnit): float
    {
        $category = strtolower(trim($category));
        $fromUnit = strtolower(trim($fromUnit));
        $toUnit = strtolower(trim($toUnit));

        $this->validateUnits($category, $fromUnit, $toUnit);

        if ($fromUnit === $toUnit) {
            return $value;
        }

        return match ($category) {
            'length' => $this->convertBaseUnit($value, $fromUnit, $toUnit, self::LENGTH_UNITS),
            'weight' => $this->convertBaseUnit($value, $fromUnit, $toUnit, self::WEIGHT_UNITS),
            'temperature' => $this->convertTemperature($value, $fromUnit, $toUnit),
            default => throw new InvalidArgumentException("Kategori '{$category}' tidak didukung."),
        };
    }

    private function convertBaseUnit(float $value, string $fromUnit, string $toUnit, array $unitTable): float
    {
        $baseValue = $value * $unitTable[$fromUnit];

        return $baseValue / $unitTable[$toUnit];
    }

    private function convertTemperature(float $value, string $fromUnit, string $toUnit): float
    {
        $celsius = match ($fromUnit) {
            'c' => $value,
            'f' => ($value - 32.0) * (5.0 / 9.0),
            'k' => $value - 273.15,
        };

        return match ($toUnit) {
            'c' => $celsius,
            'f' => ($celsius * (9.0 / 5.0)) + 32.0,
            'k' => $celsius + 273.15,
        };
    }

    private function validateUnits(string $category, string $fromUnit, string $toUnit): void
    {
        $categories = $this->getSupportedCategories();

        if (!array_key_exists($category, $categories)) {
            throw new InvalidArgumentException("Kategori '{$category}' tidak valid.");
        }

        $validUnits = $categories[$category];

        if (!in_array($fromUnit, $validUnits, true)) {
            throw new InvalidArgumentException("Satuan asal '{$fromUnit}' tidak valid untuk kategori '{$category}'.");
        }

        if (!in_array($toUnit, $validUnits, true)) {
            throw new InvalidArgumentException("Satuan tujuan '{$toUnit}' tidak valid untuk kategori '{$category}'.");
        }
    }

    public function formatResult(float $value, int $precision = 6): float
    {
        return round($value, $precision);
    }
}