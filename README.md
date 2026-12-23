# DCIT 201: Programming I, Assignment 2

## a) Student details

- **Name:** Lewis-Sottie Emmanuella Edem Afie
- **Student ID:** 22475716

## b) Repository

https://github.com/wysdem-cyber/dcit201-assignment2-php-22475716

## c) How to run each question

PHP 8.1 or later is required. Start from the top folder of the repository.

**Question 1: Encapsulation**

```bash
cd q1-encapsulation
php index.php
cd ..
```

**Question 2: Inheritance**

```bash
cd q2-inheritance
php index.php
cd ..
```

**Question 3: Polymorphism**

```bash
cd q3-polymorphism
php index.php
cd ..
```

**Question 4: Abstraction**

```bash
cd q4-abstraction
php index.php
cd ..
```

## d) Output of each question

### Question 1: Encapsulation

```text
Student: Ama Mensah (12345678)
Average with no scores: 0
DCIT 201, 85: added
DCIT 203, 72: added
MATH 223, 64: added
DCIT 205, 120 (above 100): rejected
DCIT 205, -5 (below 0): rejected
DCIT 201, 90 (duplicate): rejected
dcit201, 70 (bad format): rejected
Score for DCIT 201: 85
Courses: 3
Average: 73.67
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: C
Grade for DCIT 205: N/A
New name: Ama Serwaa Mensah
Caught: Name cannot be empty.
Caught: Student ID must be exactly 8 digits.
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### Question 2: Inheritance

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-11-30
Electric Kettle (EL-001) - GHS 150.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2000.00 | Warranty: 24 months | Storage: 128 GB
FD-001 expired on 2026-12-23? No
FD-002 expired on 2026-12-23? Yes
After 10% discount: Galaxy A15 (PH-001) - GHS 1800.00 | Warranty: 24 months | Storage: 128 GB
New price: GHS 1,800.00
Caught: Discount must be from 0 to 100.
Phone is a Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Question 3: Polymorphism

```text
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0.
```

### Question 4: Abstraction

```text
Student,Lab,Score
Ama Mensah,Lab 1,18
Kofi Boateng,Lab 1,15
Efua Asante,Lab 1,20
Records: 3 | Generated on 2026-12-23
Saved: output/lab-scores.csv

# DCIT 201 Lab Scores

| Student | Lab | Score |
| --- | --- | --- |
| Ama Mensah | Lab 1 | 18 |
| Kofi Boateng | Lab 1 | 15 |
| Efua Asante | Lab 1 | 20 |

Records: 3 | Generated on 2026-12-23
Saved: output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

## e) "In your README" answers

### Question 1

`private` controls **who** can access a property: only code inside the same class. `readonly` controls **how often** it can be written: once, after which it cannot be changed.

`$studentId` is public and readonly because other code needs to read it, but it must never change after the record is created. `$scores` is private because it does change when courses are added, and every change must pass the checks in `addScore()`.

### Question 2

`$name` is `protected`, so it is visible in `Product` and all its subclasses, including `SmartPhone`. `$sku` is `private`, so it is visible only inside `Product`. A subclass must use `getSku()` to read it.

This method was temporarily added to `FoodItem`:

```php
public function getSku(): string
{
    return "FOOD";
}
```

PHP reported:

```text
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 27
```

`getSku()` is declared `final` in `Product`, so no subclass may override it. This protects the stock code. The method was removed afterwards.

### Question 3

`checkout()` only knows that it receives a `PaymentMethod`, which guarantees `getName()` and `getFee()`. When it calls them, PHP runs the version belonging to the actual object, so each class gives its own name and fee.

To support a gift voucher, I would add a new class, for example `GiftVoucher`, that implements `PaymentMethod`, then create an object of it where payments are made. `checkout()`, the interface and the other payment classes would not change.

### Question 4

`export()` is `final` because the order (header, rows, footer) must be the same for every exporter. `formatHeader()` and `formatRow()` are abstract because each format writes them differently, so each subclass must supply its own.

- The **interface** `Exportable` is the contract: anything that can export and name its file extension. `saveReport()` depends only on this.
- The **abstract class** `ReportExporter` holds what the exporters share: the title, the date, the footer and the fixed export steps.
- The **trait** `Timestampable` is reusable code for the date stamp that any class could include, whatever its parent is.


