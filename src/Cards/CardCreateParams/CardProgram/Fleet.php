<?php

declare(strict_types=1);

namespace Increase\Cards\CardCreateParams\CardProgram;

use Increase\Cards\CardCreateParams\CardProgram\Fleet\Prompt;
use Increase\Cards\CardCreateParams\CardProgram\Fleet\PurchaseRestrictions;
use Increase\Core\Attributes\Optional;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Details for a fleet card. Required if `program_type` is equal to `fleet`.
 *
 * @phpstan-import-type PromptShape from \Increase\Cards\CardCreateParams\CardProgram\Fleet\Prompt
 * @phpstan-import-type PurchaseRestrictionsShape from \Increase\Cards\CardCreateParams\CardProgram\Fleet\PurchaseRestrictions
 *
 * @phpstan-type FleetShape = array{
 *   prompts?: list<Prompt|PromptShape>|null,
 *   purchaseRestrictions?: null|PurchaseRestrictions|PurchaseRestrictionsShape,
 * }
 */
final class Fleet implements BaseModel
{
    /** @use SdkModel<FleetShape> */
    use SdkModel;

    /**
     * The data the terminal prompts the cardholder for when the card is used, in order. The cardholder enters each value as digits and can skip a prompt. If not provided, the cardholder is not prompted.
     *
     * @var list<Prompt>|null $prompts
     */
    #[Optional(list: Prompt::class)]
    public ?array $prompts;

    /**
     * Restricts what the card can be used to purchase at fuel merchants. The restrictions are enforced by terminals that support Visa Fleet chip cards. If not provided, the card is not restricted.
     */
    #[Optional('purchase_restrictions')]
    public ?PurchaseRestrictions $purchaseRestrictions;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<Prompt|PromptShape>|null $prompts
     * @param PurchaseRestrictions|PurchaseRestrictionsShape|null $purchaseRestrictions
     */
    public static function with(
        ?array $prompts = null,
        PurchaseRestrictions|array|null $purchaseRestrictions = null,
    ): self {
        $self = new self;

        null !== $prompts && $self['prompts'] = $prompts;
        null !== $purchaseRestrictions && $self['purchaseRestrictions'] = $purchaseRestrictions;

        return $self;
    }

    /**
     * The data the terminal prompts the cardholder for when the card is used, in order. The cardholder enters each value as digits and can skip a prompt. If not provided, the cardholder is not prompted.
     *
     * @param list<Prompt|PromptShape> $prompts
     */
    public function withPrompts(array $prompts): self
    {
        $self = clone $this;
        $self['prompts'] = $prompts;

        return $self;
    }

    /**
     * Restricts what the card can be used to purchase at fuel merchants. The restrictions are enforced by terminals that support Visa Fleet chip cards. If not provided, the card is not restricted.
     *
     * @param PurchaseRestrictions|PurchaseRestrictionsShape $purchaseRestrictions
     */
    public function withPurchaseRestrictions(
        PurchaseRestrictions|array $purchaseRestrictions
    ): self {
        $self = clone $this;
        $self['purchaseRestrictions'] = $purchaseRestrictions;

        return $self;
    }
}
