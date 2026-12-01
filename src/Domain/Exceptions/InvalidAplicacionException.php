<?php

declare(strict_types=1);

namespace App\Domain\Exceptions;

final class InvalidAplicacionException extends DomainRuleException
{
    public static function becauseFieldIsEmpty(string $field): self
    {
        return new self("The field {$field} must not be empty.");
    }

    public static function becauseFieldIsTooShort(string $field, int $min): self
    {
        return new self("The field {$field} must contain at least {$min} characters.");
    }

    public static function becauseFieldIsTooLong(string $field, int $max): self
    {
        return new self("The field {$field} must not exceed {$max} characters.");
    }

    public static function becauseIdFormatIsInvalid(string $value): self
    {
        return new self("The application id {$value} is not a valid UUID.");
    }

    public static function becauseEmailFormatIsInvalid(string $value): self
    {
        return new self("The email {$value} does not have a valid format.");
    }

    public static function becauseWebFormatIsInvalid(string $value): self
    {
        return new self("The web address {$value} must be a valid http or https URL.");
    }

    public static function becausePriceIsInvalid(string $value): self
    {
        return new self("The price {$value} must be a number greater than or equal to zero.");
    }

    public static function becauseInstallerSizeIsInvalid(string $value): self
    {
        return new self("The installer size {$value} must be a number greater than zero.");
    }

    public static function becauseBitsAreInvalid(int $value): self
    {
        return new self("The number of bits {$value} is invalid. Allowed values: 32, 64.");
    }

    /** @param list<string> $allowed */
    public static function becauseValueIsNotAllowed(string $field, string $value, array $allowed): self
    {
        return new self(
            "The value {$value} is not valid for {$field}. Allowed values: " . implode(', ', $allowed) . '.'
        );
    }

    public static function becauseSecondaryLanguageEqualsPrimary(string $language): self
    {
        return new self("The secondary language must be different from the primary language ({$language}).");
    }

    public static function becauseLicenseRequiresZeroPrice(string $license): self
    {
        return new self("A {$license} license requires the price to be zero.");
    }

    public static function becauseLicenseRequiresPositivePrice(string $license): self
    {
        return new self("A {$license} license requires a price greater than zero.");
    }
}
