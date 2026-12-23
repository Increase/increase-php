<?php

declare(strict_types=1);

namespace Increase\Cards;

use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Concerns\SdkParams;
use Increase\Core\Contracts\BaseModel;

/**
 * Set a Card's PIN from a PIN that was encrypted in your end user's browser, so that the plaintext PIN never passes through your systems. Use the [Card PIN encryption library](/documentation/card-pin-encryption) to produce the `encrypted_pin`, passing it the identifier of this Card. Each `encrypted_pin` can only be submitted once, can only be used with the Card it was encrypted for, and expires 15 minutes after it is created. This returns the Card rather than its details, so that the PIN is not sent back to you.
 *
 * @see Increase\Services\CardsService::updateEncryptedPin()
 *
 * @phpstan-type CardUpdateEncryptedPinParamsShape = array{encryptedPin: string}
 */
final class CardUpdateEncryptedPinParams implements BaseModel
{
    /** @use SdkModel<CardUpdateEncryptedPinParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The PIN, encrypted in your end user's browser with the Card PIN encryption library for this Card. Treat this as an opaque string.
     */
    #[Required('encrypted_pin')]
    public string $encryptedPin;

    /**
     * `new CardUpdateEncryptedPinParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CardUpdateEncryptedPinParams::with(encryptedPin: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CardUpdateEncryptedPinParams)->withEncryptedPin(...)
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
     */
    public static function with(string $encryptedPin): self
    {
        $self = new self;

        $self['encryptedPin'] = $encryptedPin;

        return $self;
    }

    /**
     * The PIN, encrypted in your end user's browser with the Card PIN encryption library for this Card. Treat this as an opaque string.
     */
    public function withEncryptedPin(string $encryptedPin): self
    {
        $self = clone $this;
        $self['encryptedPin'] = $encryptedPin;

        return $self;
    }
}
