<?php

declare(strict_types=1);

namespace Increase\Cards\CardCreateParams\CardProgram\Fleet\PurchaseRestrictions\AllowedCategory;

/**
 * The category that is allowed.
 */
enum Category: string
{
    case GASOLINE = 'gasoline';

    case DIESEL = 'diesel';

    case OFF_ROAD_FUEL = 'off_road_fuel';

    case ELECTRIC_VEHICLE_CHARGING = 'electric_vehicle_charging';

    case NATURAL_GAS = 'natural_gas';

    case KEROSENE = 'kerosene';

    case AVIATION_FUEL = 'aviation_fuel';

    case MARINE_FUEL = 'marine_fuel';

    case PACKAGED_FUEL = 'packaged_fuel';

    case VEHICLE_PRODUCTS_AND_SERVICES = 'vehicle_products_and_services';

    case AVIATION_PRODUCTS_AND_SERVICES = 'aviation_products_and_services';

    case MARINE_PRODUCTS_AND_SERVICES = 'marine_products_and_services';

    case MERCHANDISE = 'merchandise';

    case STORE_SERVICES = 'store_services';

    case TOBACCO = 'tobacco';

    case ALCOHOL = 'alcohol';

    case FOOD = 'food';

    case LOTTERY = 'lottery';

    case MONEY_ORDERS = 'money_orders';

    case HEALTH_AND_BEAUTY = 'health_and_beauty';

    case GENERAL_PUBLICATIONS = 'general_publications';

    case PREPAID_AND_BILL_PAY = 'prepaid_and_bill_pay';

    case CANNABINOIDS = 'cannabinoids';
}
