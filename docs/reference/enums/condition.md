# Condition Enum

<DocsBadge path="sell/inventory/types/slr:ConditionEnum" />

This enumeration type is used to indicate the condition of the item. Item conditions can vary with
each eBay Category. For more information on item conditions, including condition ID and name values,
see Item condition ID and name values.

| Value           | Description                        |
| --------------- | ---------------------------------- |
| `NEW` | This enumeration value indicates that the inventory item is a brand-new, unopened item in its original packaging. This enumeration value should be used if the Condition ID value is 1000. |
| `LIKE_NEW` | This enumeration value indicates that the inventory item is in 'like-new' condition. In other words, the item has been opened, but very lightly used if used at all. This condition typically applies to books or DVDs. This enumeration value should be used if the Condition ID value is 2750. Note: This condition enumeration value should be used for trading card categories to indicate that a trading card is Graded. |
| `NEW_OTHER` | This enumeration value indicates that the inventory item is a new, unused item, but it may be missing the original packaging or perhaps not sealed. When a seller specifies this condition for an item, that seller should also provide a more detailed explanation of the item's condition in the conditionDescription field. This enumeration value should be used if the Condition ID value is 1500. |
| `NEW_WITH_DEFECTS` | This enumeration value indicates that the inventory item is a new, unused item, but it has defects. This item condition is typically applicable to clothing or shoes that may have scuffs, hanging threads, missing buttons, etc. When a seller specifies this condition for an item, that seller should also provide a more detailed explanation of the item's condition in the conditionDescription field. This enumeration value should be used if the Condition ID value is 1750. |
| `MANUFACTURER_REFURBISHED` | Important! This enumeration value should no longer be used, as the 'Manufacturer Refurbished' item condition is no longer a valid item condition on any eBay marketplace. In all eBay marketplaces, Condition ID 2000 now maps to item condition 'Certified Refurbished', and not 'Manufacturer Refurbished'. If the MANUFACTURER_REFURBISHED enum is used, it will be accepted but automatically converted by eBay to CERTIFIED_REFURBISHED. In the future, the MANUFACTURER_REFURBISHED may start triggering an error if used. |
| `CERTIFIED_REFURBISHED` | This enumeration value indicates that the inventory item is in pristine, like-new condition and has been inspected, cleaned and refurbished by the manufacturer or a manufacturer-approved vendor. The item will be in new packaging with original or new accessories. This enumeration value should be used if the Condition ID value is 2000. Note: This CERTIFIED_REFURBISHED value has replaced the deprecated MANUFACTURER_REFURBISHED value. eBay will automatically convert the condition value of existing inventory items from MANUFACTURER_REFURBISHED to CERTIFIED_REFURBISHED. Sellers must go through an application and qualification process to become eligible to list with 'Certified - Refurbished' item condition. Sellers interested in the eligibility requirements to list with 'Certified Refurbished' should see the Certified refurbished program page in Seller Center. |
| `EXCELLENT_REFURBISHED` | This enumeration value indicates that the inventory item is in like new condition and has been inspected, cleaned, and refurbished by the manufacturer or a manufacturer-approved vendor. When a seller specifies this condition for an item, that seller should also provide a more detailed explanation of the item's condition in the conditionDescription field. This enumeration value should be used if the Condition ID value is 2010. Note: This item condition is limited to a select number of eBay marketplaces and categories. See Category and marketplace support for the eBay Refurbished Program for more information. Sellers must go through an application and qualification process to become eligible to list with the 'Excellent - Refurbished' item condition. Sellers interested in the eligibility requirements to list with 'Excellent Refurbished' should see the Certified refurbished program page in Seller Center. |
| `VERY_GOOD_REFURBISHED` | This enumeration value indicates that the inventory item shows minimal wear and has been inspected, cleaned, and refurbished by the manufacturer or a manufacturer-approved vendor. When a seller specifies this condition for an item, that seller should also provide a more detailed explanation of the item's condition in the conditionDescription field. This enumeration value should be used if the Condition ID value is 2020. Note: This item condition is limited to a select number of eBay marketplaces and categories. See Category and marketplace support for the eBay Refurbished Program for more information. Sellers must go through an application and qualification process to become eligible to list with the 'Very Good - Refurbished' item condition. Sellers interested in the eligibility requirements to list with 'Very Good Refurbished' should see the Certified refurbished program page in Seller Center. |
| `GOOD_REFURBISHED` | This enumeration value indicates that the inventory item shows moderate wear and has been inspected, cleaned, and refurbished by the manufacturer or a manufacturer-approved vendor. When a seller specifies this condition for an item, that seller should also provide a more detailed explanation of the item's condition in the conditionDescription field. This enumeration value should be used if the Condition ID value is 2030. Note: This item condition is limited to a select number of eBay marketplaces and categories. See Category and marketplace support for the eBay Refurbished Program for more information. Sellers must go through an application and qualification process to become eligible to list with the 'Good - Refurbished' item condition. Sellers interested in the eligibility requirements to list with 'Good Refurbished' should see the Certified refurbished program page in Seller Center. |
| `SELLER_REFURBISHED` | This enumeration value indicates that the inventory item has been restored to working order by the eBay seller or a third party. This means the item was inspected, cleaned, and repaired to full working order and is in excellent condition. This item may or may not be in original packaging. When a seller specifies this condition for an item, that seller should also provide a more detailed explanation of the item's condition in the conditionDescription field. This enumeration value should be used if the Condition ID value is 2500. Note: This item condition has been replaced by the 'Excellent - Refurbished', 'Very Good - Refurbished', and 'Good - Refurbished' item conditions in a select number of eBay marketplaces and categories. See Category and marketplace support for the eBay Refurbished Program for more information. |
| `USED_EXCELLENT` | This enumeration value indicates that the inventory item is used but in excellent condition. When a seller specifies this condition for an item, that seller should also provide a more detailed explanation of the item's condition in the conditionDescription field. This enumeration value should be used if the Condition ID value is 3000. Note: This condition enumeration value should be used for apparel categories to indicate that the condition is Pre-owned - Good. This condition means that the item has been gently used, but is in good condition and has light signs of wear. |
| `USED_VERY_GOOD` | This enumeration value indicates that the inventory item is used but in very good condition. When a seller specifies this condition for an item, that seller should also provide a more detailed explanation of the item's condition in the conditionDescription field. This enumeration value should be used if the Condition ID value is 4000. Note: This condition enumeration value should be used for trading card categories to indicate that a trading card is Ungraded. |
| `USED_GOOD` | This enumeration value indicates that the inventory item is used but in good condition. When a seller specifies this condition for an item, that seller should also provide a more detailed explanation of the item's condition in the conditionDescription field. This enumeration value should be used if the Condition ID value is 5000. |
| `USED_ACCEPTABLE` | This enumeration value indicates that the inventory item is in acceptable condition. When a seller specifies this condition for an item, that seller should also provide a more detailed explanation of the item's condition in the conditionDescription field. This enumeration value should be used if the Condition ID value is 6000. |
| `FOR_PARTS_OR_NOT_WORKING` | This enumeration value indicates that the inventory item is not fully functioning as originally designed. A buyer will generally buy an item in this condition knowing that the item will need to be repaired, or a buyer will buy that item just to use one or more of the parts/components that comprise the item. When a seller specifies this condition for an item, that seller should also provide a more detailed explanation of the item's condition in the conditionDescription field. This enumeration value should be used if the Condition ID value is 7000. |
| `PRE_OWNED_EXCELLENT` | This enumeration value indicates that the inventory item has been previously owned, but is in excellent condition. The item may have been previously worn, but is like new with little to no signs of wear. When a seller specifies this condition for an item, that seller should also provide a more detailed explanation of the item's condition in the conditionDescription field. This enumeration value should be used if the Condition ID value is 2990. Note: This condition enumeration value is only applicable for apparel categories. |
| `PRE_OWNED_FAIR` | This enumeration value indicates that the inventory item has been previously owned and is in fair condition. The item has significant visible flaws, heavy signs of wear, and/or missing or damaged components. When a seller specifies this condition for an item, that seller should also provide a more detailed explanation of the item's condition in the conditionDescription field. This enumeration value should be used if the Condition ID value is 3010. Note: This condition enumeration value is only applicable for apparel categories. |

## Example

```php
use Rat\eBaySDK\Enums\Condition;

Condition::NEW;
```

## convertFromCode(string|int $code)

Converts an eBay condition ID (numeric or string) into the corresponding Condition enum value.

```php
use Rat\eBaySDK\Enums\Condition;

Condition::convertFromCode(1000); // Returns: Condition::NEW
```

## convertCode

> [!WARNING]
> `Condition::convertCode()` is deprecated. Use `Condition::convertFromCode()` instead.
> Both return `null` for unknown IDs.

## convertToCode(string|self $value)

Converts a `Condition` enum value (or string-version) into its corresponding eBay condition ID.

```php
use Rat\eBaySDK\Enums\Condition;

Condition::convertToCode(Condition::NEW); // Returns: 1000
```
