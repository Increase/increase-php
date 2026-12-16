<?php

declare(strict_types=1);

namespace Increase\PendingTransactions\PendingTransaction\Source\CardAuthorization\NetworkDetails\Visa\Fleet;

enum NonFuelProductCode: string
{
    case MOTOR_OIL = 'motor_oil';

    case OIL_CHANGE = 'oil_change';

    case ENGINE_SERVICE = 'engine_service';

    case TRANSMISSION_SERVICE = 'transmission_service';

    case BRAKE_SERVICE = 'brake_service';

    case REPAIRS = 'repairs';

    case TIRES_BATTERIES_AND_ACCESSORIES = 'tires_batteries_and_accessories';

    case TIRES = 'tires';

    case BATTERIES = 'batteries';

    case VEHICLE_ACCESSORIES = 'vehicle_accessories';

    case VEHICLE_GLASS = 'vehicle_glass';

    case CAR_WASH = 'car_wash';

    case DE_ICING = 'de_icing';

    case AUXILIARY_POWER_UNIT_OR_AIRCRAFT_JUMP_SEAT = 'auxiliary_power_unit_or_aircraft_jump_seat';

    case HANGAR_FEE = 'hangar_fee';

    case LANDING_FEE = 'landing_fee';

    case RAMP_FEES = 'ramp_fees';

    case CALL_OUT_FEE = 'call_out_fee';

    case AIRCRAFT_RENTAL = 'aircraft_rental';

    case INSTRUCTION_FEE = 'instruction_fee';

    case MISCELLANEOUS_AVIATION_PRODUCTS_SERVICES = 'miscellaneous_aviation_products_services';

    case FLIGHT_PLANNING_FEES = 'flight_planning_fees';

    case WEATHER_FEES = 'weather_fees';

    case CHARTER_FEE = 'charter_fee';

    case AIRCRAFT_GROUND_HAULING = 'aircraft_ground_hauling';

    case COMMUNICATION_FEE = 'communication_fee';

    case AIRCRAFT_CLEANING = 'aircraft_cleaning';

    case CARGO_HANDLING = 'cargo_handling';

    case AIRCRAFT_ACCESSORIES = 'aircraft_accessories';

    case AVIONICS = 'avionics';

    case AIRCRAFT_MAINTENANCE = 'aircraft_maintenance';

    case AIRCRAFT_FUEL_ADDITIVE = 'aircraft_fuel_additive';

    case CATERING = 'catering';

    case GENERAL_HEALTH_BEAUTY_CARE = 'general_health_beauty_care';

    case GENERAL_GROCERY = 'general_grocery';

    case SODA = 'soda';

    case BEER_ALCOHOLIC = 'beer_alcoholic';

    case GENERAL_DAIRY = 'general_dairy';

    case MISCELLANEOUS = 'miscellaneous';

    case SALES_TAX = 'sales_tax';

    case STORAGE = 'storage';

    case AIRCRAFT_GROUND_POWER_UNIT = 'aircraft_ground_power_unit';

    case AIRCRAFT_LABOR = 'aircraft_labor';

    case AIRCRAFT_WORK_ORDER = 'aircraft_work_order';

    case AIRCRAFT_SERVICE = 'aircraft_service';

    case TRANSPORTATION = 'transportation';

    case FLIGHT_PLANS_WEATHER_BRIEF = 'flight_plans_weather_brief';

    case PILOT_SUPPLIES = 'pilot_supplies';

    case AIRCRAFT_PARKING_FEES = 'aircraft_parking_fees';

    case AIRCRAFT_TIE_DOWN_FEES = 'aircraft_tie_down_fees';

    case AIRCRAFT_SANITATION_FEES = 'aircraft_sanitation_fees';

    case AIRCRAFT_PARTS = 'aircraft_parts';

    case OXYGEN = 'oxygen';

    case DE_FUEL = 'de_fuel';

    case RE_SERVICE = 're_service';

    case STATIC_DISSIPATER_ADDITIVE = 'static_dissipater_additive';

    case CORROSION_INHIBITOR = 'corrosion_inhibitor';

    case AIRPORT_FEES = 'airport_fees';

    case OVERTIME_FEES = 'overtime_fees';

    case IT_BLADDER = 'it_bladder';

    case GROUND_EQUIPMENT_SERVICE_FEES = 'ground_equipment_service_fees';

    case SECURE_FEES = 'secure_fees';

    case FLOW_FEE = 'flow_fee';

    case GENERAL_AUTOMOTIVE_MERCHANDISE = 'general_automotive_merchandise';

    case OIL_FILTER = 'oil_filter';

    case WORK_ORDER = 'work_order';

    case ANTI_FREEZE = 'anti_freeze';

    case WASHER_FLUID = 'washer_fluid';

    case BRAKE_FLUID = 'brake_fluid';

    case FEDERAL_EXCISE_TAX_TIRES = 'federal_excise_tax_tires';

    case TIRE_ROTATION = 'tire_rotation';

    case LUBE = 'lube';

    case INSPECTION = 'inspection';

    case LABOR = 'labor';

    case TOWING = 'towing';

    case ROAD_SERVICE = 'road_service';

    case VEHICLE_PARTS = 'vehicle_parts';

    case PREVENTATIVE_MAINTENANCE = 'preventative_maintenance';

    case AIR_CONDITIONING_SERVICE = 'air_conditioning_service';

    case EXHAUST_SERVICE = 'exhaust_service';

    case BODY_WORK = 'body_work';

    case SYNTHETIC_OIL = 'synthetic_oil';

    case LAMPS = 'lamps';

    case WIPERS = 'wipers';

    case HOSES = 'hoses';

    case TIRE_RELATED_WHEEL_BALANCE_VALVE_STEM = 'tire_related_wheel_balance_valve_stem';

    case SERVICE_PACKAGE = 'service_package';

    case VEHICLE_PARKING = 'vehicle_parking';

    case TRUCK_TANK_CLEANING = 'truck_tank_cleaning';

    case OTHER_LUBRICANTS = 'other_lubricants';

    case VEHICLE_FUEL_ADDITIVES_TREATMENT_INJECTED = 'vehicle_fuel_additives_treatment_injected';

    case VEHICLE_RENTAL = 'vehicle_rental';

    case AIR_FILTER = 'air_filter';

    case VEHICLE_PREPARATION = 'vehicle_preparation';

    case FUEL_SYSTEM = 'fuel_system';

    case MISCELLANEOUS_VEHICLE_PRODUCTS_SERVICES = 'miscellaneous_vehicle_products_services';

    case GENERAL_DISPENSED_BEVERAGE = 'general_dispensed_beverage';

    case HOT_DISPENSED_BEVERAGES = 'hot_dispensed_beverages';

    case COLD_DISPENSED_BEVERAGES = 'cold_dispensed_beverages';

    case FROZEN_DISPENSED_BEVERAGES = 'frozen_dispensed_beverages';

    case OTHER_DISPENSED_BEVERAGES = 'other_dispensed_beverages';

    case GENERAL_SNACKS = 'general_snacks';

    case SALTY_SNACKS = 'salty_snacks';

    case ALTERNATIVE_SNACKS = 'alternative_snacks';

    case SWEET_SNACKS_PACKAGED = 'sweet_snacks_packaged';

    case GENERAL_CANDY = 'general_candy';

    case FLUID_MILK_PRODUCTS = 'fluid_milk_products';

    case PACKAGED_ICE_CREAM_NOVELTIES = 'packaged_ice_cream_novelties';

    case OTHER_DAIRY = 'other_dairy';

    case GROCERIES_EDIBLE = 'groceries_edible';

    case GROCERIES_NON_EDIBLE = 'groceries_non_edible';

    case GROCERIES_PERISHABLE = 'groceries_perishable';

    case BREAD_PACKAGED = 'bread_packaged';

    case FROZEN_FOODS = 'frozen_foods';

    case GENERAL_ALCOHOL = 'general_alcohol';

    case BEER_NON_ALCOHOLIC = 'beer_non_alcoholic';

    case WINE = 'wine';

    case LIQUOR = 'liquor';

    case GENERAL_DELI = 'general_deli';

    case PACKAGED_SANDWICHES_DELI_PRODUCTS = 'packaged_sandwiches_deli_products';

    case PREPARED_FOODS = 'prepared_foods';

    case DELI_ITEMS = 'deli_items';

    case GENERAL_FOODSERVICE = 'general_foodservice';

    case GENERAL_LOTTERY = 'general_lottery';

    case LOTTERY_INSTANT = 'lottery_instant';

    case LOTTERY_ONLINE = 'lottery_online';

    case LOTTERY_OTHER = 'lottery_other';

    case GENERAL_MONEY_ORDER = 'general_money_order';

    case MONEY_ORDER_VENDOR_PAYMENT = 'money_order_vendor_payment';

    case MONEY_ORDER_PAYROLL_CHECK = 'money_order_payroll_check';

    case MONEY_ORDER_GIFT_CERTIFICATE = 'money_order_gift_certificate';

    case MONEY_ORDER_REFUND_CHECK = 'money_order_refund_check';

    case MONEY_ORDER_OFFICIAL_CHECK = 'money_order_official_check';

    case MONEY_ORDER_REBATE_CHECK = 'money_order_rebate_check';

    case MONEY_ORDER_DIVIDEND_CHECK = 'money_order_dividend_check';

    case MONEY_ORDER_UTILITY_CHECK = 'money_order_utility_check';

    case GENERAL_STORE_SERVICE = 'general_store_service';

    case HOME_DELIVERY = 'home_delivery';

    case PREPAID_CARDS_PURCHASE = 'prepaid_cards_purchase';

    case PREPAID_CARDS_ACTIVATION_RECHARGE = 'prepaid_cards_activation_recharge';

    case MEMBERSHIP_LOYALTY = 'membership_loyalty';

    case GENERAL_PUBLICATIONS = 'general_publications';

    case PIN_ACTIVATE_PREPAID_CARD = 'pin_activate_prepaid_card';

    case PIN_RETURN_PREPAID_CARD = 'pin_return_prepaid_card';

    case ENABLE_DEVICE_HANDSET_UNLOCK = 'enable_device_handset_unlock';

    case DISABLE_DEVICE_HANDSET_LOCK = 'disable_device_handset_lock';

    case THIRD_PARTY_PREPAID_CARD_ACTIVATE = 'third_party_prepaid_card_activate';

    case THIRD_PARTY_PREPAID_CARD_RELOAD = 'third_party_prepaid_card_reload';

    case FINANCIAL_PREPAID_CARD_ACTIVATE = 'financial_prepaid_card_activate';

    case FINANCIAL_PREPAID_CARD_RELOAD = 'financial_prepaid_card_reload';

    case PROPRIETARY_PREPAID_CARD_ACTIVATE = 'proprietary_prepaid_card_activate';

    case PROPRIETARY_PREPAID_CARD_RELOAD = 'proprietary_prepaid_card_reload';

    case GENERAL_PURPOSE_ACTIVATE = 'general_purpose_activate';

    case GENERAL_PURPOSE_RELOAD = 'general_purpose_reload';

    case REAL_TIME_RECHARGE = 'real_time_recharge';

    case WIRELESS_REAL_TIME_RECHARGE = 'wireless_real_time_recharge';

    case SINGLE_PAYEE_BILL_PAY = 'single_payee_bill_pay';

    case MULTIPLE_PAYEE_BILL_PAY = 'multiple_payee_bill_pay';

    case PACKAGED_DIESEL_EXHAUST_FLUID = 'packaged_diesel_exhaust_fluid';

    case PACKAGED_B99 = 'packaged_b99';

    case PACKAGED_B100 = 'packaged_b100';

    case PACKAGED_ADDITIVE = 'packaged_additive';

    case PACKAGED_KEROSENE = 'packaged_kerosene';

    case PACKAGED_PROPANE = 'packaged_propane';

    case MISCELLANEOUS_PACKAGED_FUELS = 'miscellaneous_packaged_fuels';

    case MARINE_SERVICE = 'marine_service';

    case MARINE_LABOR = 'marine_labor';

    case MARINE_WORK_ORDER = 'marine_work_order';

    case LAUNCH_FEE = 'launch_fee';

    case SLIP_RENTAL = 'slip_rental';

    case MISCELLANEOUS_MARINE_PRODUCTS_SERVICES = 'miscellaneous_marine_products_services';

    case SCALES = 'scales';

    case SHOWER = 'shower';

    case TIRE_REPAIR = 'tire_repair';

    case LODGING = 'lodging';

    case WASH_OUT = 'wash_out';

    case TRAILER_WASH = 'trailer_wash';

    case RECREATIONAL_VEHICLE_DUMP_FEE = 'recreational_vehicle_dump_fee';

    case ELECTRIC_VEHICLE_CHARGING_FEE = 'electric_vehicle_charging_fee';

    case ELECTRIC_VEHICLE_BATTERY_EXCHANGES = 'electric_vehicle_battery_exchanges';

    case TOLL_PAYMENTS = 'toll_payments';

    case SELF_SERVICE_CAR_WASH = 'self_service_car_wash';

    case CAR_CARE_DETAILING = 'car_care_detailing';

    case CANNABIDIOL = 'cannabidiol';

    case DISCOUNT = 'discount';

    case COUPON = 'coupon';

    case LOTTERY_PAY_OUT_INSTANT = 'lottery_pay_out_instant';

    case LOTTERY_PAY_OUT_ONLINE = 'lottery_pay_out_online';

    case LOTTERY_PAY_OUT_OTHER = 'lottery_pay_out_other';

    case SPLIT_TENDER = 'split_tender';

    case TAX_DISCOUNT_FORGIVEN = 'tax_discount_forgiven';

    case LOCAL_DISCOUNT = 'local_discount';

    case POINT_OF_SALE_LOYALTY_RESERVED_DISCOUNT = 'point_of_sale_loyalty_reserved_discount';

    case BOTTLE_DEPOSIT_REFUND = 'bottle_deposit_refund';

    case MISCELLANEOUS_NEGATIVE_ADMINISTRATIVE = 'miscellaneous_negative_administrative';

    case TAX = 'tax';

    case CASH_BACK = 'cash_back';

    case CASH_BACK_FEE = 'cash_back_fee';

    case FEE = 'fee';

    case MISCELLANEOUS_AVIATION_TAX = 'miscellaneous_aviation_tax';

    case CANADIAN_GOODS_AND_SERVICES_TAX_OR_HARMONIZED_SALES_TAX_OR_VALUE_ADDED_TAX = 'canadian_goods_and_services_tax_or_harmonized_sales_tax_or_value_added_tax';

    case CANADIAN_PROVINCIAL_SALES_TAX_OR_QUEBEC_SALES_TAX_OR_VALUE_ADDED_TAX = 'canadian_provincial_sales_tax_or_quebec_sales_tax_or_value_added_tax';

    case SWT_RATE_CANADIAN = 'swt_rate_canadian';

    case JET_FEDERAL_EXCISE_TAX = 'jet_federal_excise_tax';

    case AVIATION_GASOLINE_FEDERAL_EXCISE_TAX = 'aviation_gasoline_federal_excise_tax';

    case CHARITY = 'charity';

    case GRATUITY = 'gratuity';

    case BOTTLE_DEPOSIT = 'bottle_deposit';

    case MISCELLANEOUS_ADMINISTRATIVE = 'miscellaneous_administrative';

    case GENERAL_MERCHANDISE = 'general_merchandise';

    case GENERAL_ICE = 'general_ice';

    case GENERAL_TOBACCO = 'general_tobacco';

    case CIGARETTES = 'cigarettes';

    case TOBACCO_OTHER = 'tobacco_other';

    case GENERAL_PACKAGED_BEVERAGE = 'general_packaged_beverage';

    case PACKAGED_BEVERAGES_NON_ALCOHOLIC = 'packaged_beverages_non_alcoholic';

    case PACKAGED_JUICE = 'packaged_juice';

    case OTHER_PACKAGED_BEVERAGES = 'other_packaged_beverages';

    case UNKNOWN = 'unknown';
}
