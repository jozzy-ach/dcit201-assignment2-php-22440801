# DCIT 201 Assignment 2 - PHP

**Full name:** Acheampong Jozzy Akua

**Student ID:** 22440801

**Public repository:** https://github.com/jozzy-ach/dcit201-assignment2-php-22440801

## Q1 - Encapsulation

### Run

```powershell
cd q1-encapsulation
php index.php
```

### Output

```text
Student ID: 22440801
Name: Acheampong Jozzy
DCIT 201: added
MATH 121: added
ENGL 111: added
Score above 100: rejected
Duplicate DCIT 201: rejected
Bad course code: rejected
Course count: 3
Average: 74.67
DCIT 201 grade: A
MATH 121 grade: C+
ENGL 111 grade: B
STAT 112 grade: N/A
DCIT 201 score: 82.5
Invalid student ID rejected: Student ID must be exactly 8 digits.
Empty record average: 0.00
Empty name rejected: Name cannot be empty.
$scores access rejected: Cannot access private property StudentRecord::$scores
$studentId change rejected: Cannot modify readonly property StudentRecord::$studentId
```

### Encapsulation differences

A `private` property can only be accessed or changed inside the class that declares it. A `readonly` property can be initialized only once, after which it cannot change. The key difference is that private controls external access, while readonly prevents later reassignment of a property.

`$studentId` is `public readonly` so external code can read the identifier and the record can identify a student, but no code can change it after construction. `$scores` is `private` because course scores must only be changed through `addScore()` and only the class should control validation and retrieval.

### AI tool statement

I used an AI coding assistant to help implement and verify Q1 and to explain PHP encapsulation concepts.

## Q2 - Inheritance

### Run

```powershell
cd q2-inheritance
php index.php
```

### Output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expiry: 2025-12-31
Fresh Milk (FD-002) - GHS 24.50 - Expiry: 2027-01-15
Laptop (EL-001) - GHS 4500.00 - Warranty: 24 months
Campus Phone X (EL-002) - GHS 2200.00 - Warranty: 12 months - Storage: 128GB
Jasmine Rice 5kg expired: yes
Fresh Milk expired: no
After 10% phone discount: Campus Phone X (EL-002) - GHS 1980.00 - Warranty: 12 months - Storage: 128GB
SmartPhone is a Product: yes
SmartPhone parent class: ElectronicItem
```

### Inheritance explanations

`SmartPhone` can use `$this->name` because `name` is declared `protected` in `Product`, so it is accessible to `Product` and every subclass. `SmartPhone` cannot use `$this->sku` because `sku` is `private` in `Product`, making it accessible only inside `Product`. Subclasses access the SKU through inherited `getSku()`.

Trying to override `getSku()` in `FoodItem` is rejected because the method is declared `final` in `Product`.

Example attempted override:

```php
class FoodItem extends Product
{
    public function getSku(): string
    {
        return 'changed';
    }
}
```

PHP error:

```text
Cannot override final method Product::getSku()
```

### AI tool statement for Q2

I used an AI coding assistant to help implement and verify Q2 and to explain PHP inheritance concepts.

## Q3 - Polymorphism

### Run

```powershell
cd q3-polymorphism
php index.php
```

### Output

```text
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: GCB Bank Transfer | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid mobile money number rejected: Mobile money phone number must be 10 digits and start with 0.
```

### Polymorphism explanation

`checkout()` accepts only an object implementing `PaymentMethod`. It calls `getName()` and `getFee()` polymorphically; PHP dispatches each call to the implementation used by the actual object. The function itself never checks or changes for a specific class.

To add a gift voucher payment type, add a `GiftVoucher` class that implements `PaymentMethod` and defines `getName()` and `getFee()`. The `checkout()` function and existing payment classes would not need to change.

### AI tool statement for Q3

I used an AI coding assistant to help implement and verify Q3 and to explain PHP polymorphism concepts.

## Q4 - Abstraction

### Run

```powershell
cd q4-abstraction
php index.php
```

### Output

```text
CSV export:
Student ID,Name,Score
22440801,Acheampong Jozzy,82.5
22440802,Ama Mensah,74
22440803,Kofi Boateng,91
3 records - Generated on 2026-12-26

Markdown export:
# Lab Scores
| Student ID | Name | Score |
| --- | --- | --- |
| 22440801 | Acheampong Jozzy | 82.5 |
| 22440802 | Ama Mensah | 74 |
| 22440803 | Kofi Boateng | 91 |
**3 records** - Generated on 2026-12-26

Saved CSV: C:\Users\user\Desktop\dcit201-assignment2-php-22440801\q4-abstraction\output\lab_scores.csv
Saved Markdown: C:\Users\user\Desktop\dcit201-assignment2-php-22440801\q4-abstraction\output\lab_scores.md
ReportExporter instantiation rejected: Cannot instantiate abstract class ReportExporter
```

### Abstraction explanations

`export()` is `final` because the export workflow is shared and must remain consistent: build the header, add each row, and add the footer. `formatHeader()` and `formatRow()` are abstract because their formatting differs for CSV and Markdown.

The `Exportable` interface defines the public methods required for saving and exporting a report. `ReportExporter` provides the shared export algorithm and footer behavior while deferring format-specific header and row output to subclasses. `Timestampable` supplies reusable date stamping through `stamp()` for all exporters.

### AI tool statement for Q4

I used an AI coding assistant to help implement and verify Q4 and to explain PHP abstraction concepts.
