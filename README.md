# DCIT 201 Assignment 2

- **Name:** Hafiz Alhassan
- **Student ID:** 22461566
- **Repository:** https://github.com/PIOUS777X/dcit201-assignment2-php-22461566


## Question 1

Run:

```
cd q1-encapsulation
php index.php
```

Output:

```
DCIT 201, 85: added
DCIT 203, 72.5: added
MATH 223, 64: added
STAT 221, 105: rejected
DCIT 201 again: rejected
dcit201, 50: rejected
Courses: 3
Average: 73.83
DCIT 201 grade: A
DCIT 203 grade: B
MATH 223 grade: C
UGRC 110 grade: N/A
Caught: Name cannot be empty
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId

```

### Explanation

`private` limits **who** can access a property: only code inside the class. `readonly` limits **changing** it: it can be set once and never again. `$studentId` is public so other code can read it, and readonly so nobody can change it. `$scores` is private because every change must go through `addScore()`, which checks the data.

## Question 2

Run:

```
cd q2-inheritance
php index.php
```

Output:

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-15
Electric Kettle (EL-001) - GHS 180.00, warranty 12 months
Tecno Spark (PH-001) - GHS 1500.00, warranty 12 months, 128GB storage
FD-001 expired: no
FD-002 expired: yes
After 10% discount: Tecno Spark (PH-001) - GHS 1350.00, warranty 12 months, 128GB storage
Phone is a Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Explanation

`$name` is `protected`, so subclasses such as `SmartPhone` can use it. `$sku` is `private`, so only code in `Product` can use it; subclasses call `getSku()` instead.

Error from overriding `getSku()` in `FoodItem`:

```
Fatal error: Uncaught ArgumentCountError:
Too many arguments to function Product::getSku(),
1 passed and exactly 0 expected
```

`getSku()` is declared `final`, so PHP does not allow a subclass to override it.

## Question 3

Run:

```
cd q3-polymorphism
php index.php
```

Output:

```
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: GCB Bank Transfer | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0

```

### Explanation

`checkout()` only calls `getName()` and `getFee()`. Each class has its own version, and PHP runs the one belonging to the object passed in. To add a gift voucher, I would write a new class such as `GiftVoucher implements PaymentMethod` with those two methods. `checkout()`, the interface and the other classes would not change.

## Question 4

Run:

```
cd q4-abstraction
php index.php
```

Output:

```
Name,ID,Score
Ama Mensah,11000001,85
Kofi Boateng,11000002,72
Efua Asante,11000003,64
3 records. Generated on 2026-12-29

Saved to output/scores.csv


# Lab Scores

| Name | ID | Score |
| --- | --- | --- |
| Ama Mensah | 11000001 | 85 |
| Kofi Boateng | 11000002 | 72 |
| Efua Asante | 11000003 | 64 |

3 records. Generated on 2026-12-29

Saved to output/scores.md


Caught: Cannot instantiate abstract class ReportExporter
```

### Explanation

`export()` is `final` so every report follows the same steps in the same order. `formatHeader()` and `formatRow()` are abstract because each format must supply its own.

The interface `Exportable` says what an exporter can do, so `saveReport()` accepts any of them. The abstract class `ReportExporter` holds the shared code and steps. The trait `Timestampable` is a reusable method that any class can include, whatever its parent.
