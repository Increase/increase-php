<?php

declare(strict_types=1);

namespace Increase\Cards\Card\CardProgram;

use Increase\Cards\Card\CardProgram\Fleet\Prompt;
use Increase\Cards\Card\CardProgram\Fleet\PurchaseRestrictions;
use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Details for a fleet card. Present if and only if `program_type` is equal to `fleet`.
 *
 * @phpstan-import-type PromptShape from \Increase\Cards\Card\CardProgram\Fleet\Prompt
 * @phpstan-import-type PurchaseRestrictionsShape from \Increase\Cards\Card\CardProgram\Fleet\PurchaseRestrictions
 *
 * @phpstan-type FleetShape = array{
 *   prompts: list<Prompt|PromptShape>|null,
 *   purchaseRestrictions: null|PurchaseRestrictions|PurchaseRestrictionsShape,
 * }
 */
final class Fleet implements BaseModel
{
    /** @use SdkModel<FleetShape> */
    use SdkModel;

    /**
     * The data the terminal prompts the cardholder for when the card is used, in order. If not present, the cardholder is not prompted.
     *
     * @var list<Prompt>|null $prompts
     */
    #[Required(list: Prompt::class)]
    public ?array $prompts;

    /**
     * Restricts what the card can be used to purchase at fuel merchants. If not present, the card is not restricted.
     */
    #[Required('purchase_restrictions')]
    public ?PurchaseRestrictions $purchaseRestrictions;

    /**
     * `new Fleet()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Fleet::with(prompts: ..., purchaseRestrictions: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Fleet)->withPrompts(...)->withPurchaseRestrictions(...)
     * ```
     */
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
        ?array $prompts,
        PurchaseRestrictions|array|null $purchaseRestrictions
    ): self {
        $self = new self;

        $self['prompts'] = $prompts;
        $self['purchaseRestrictions'] = $purchaseRestrictions;

        return $self;
    }

    /**
     * The data the terminal prompts the cardholder for when the card is used, in order. If not present, the cardholder is not prompted.
     *
     * @param list<Prompt|PromptShape>|null $prompts
     */
    public function withPrompts(?array $prompts): self
    {
        $self = clone $this;
        $self['prompts'] = $prompts;

        return $self;
    }

    /**
     * Restricts what the card can be used to purchase at fuel merchants. If not present, the card is not restricted.
     *
     * @param PurchaseRestrictions|PurchaseRestrictionsShape|null $purchaseRestrictions
     */
    public function withPurchaseRestrictions(
        PurchaseRestrictions|array|null $purchaseRestrictions
    ): self {
        $self = clone $this;
        $self['purchaseRestrictions'] = $purchaseRestrictions;

        return $self;
    }
}
