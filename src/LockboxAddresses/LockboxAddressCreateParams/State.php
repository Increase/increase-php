<?php

declare(strict_types=1);

namespace Increase\LockboxAddresses\LockboxAddressCreateParams;

/**
 * The two-letter United States Postal Service (USPS) abbreviation for the state the Lockbox Address should be located in.
 */
enum State: string
{
    case TX = 'TX';

    case CA = 'CA';

    case GA = 'GA';

    case FL = 'FL';

    case DC = 'DC';

    case IN = 'IN';

    case NC = 'NC';
}
