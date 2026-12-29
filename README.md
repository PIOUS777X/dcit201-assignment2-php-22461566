# DCIT 201 Assignment 2

- **Name:** Hafiz Alhassan
- **Student ID:** 22461566
- **Repository:** https://github.com/PIOUS777X/dcit201-assignment2-php-22461566

## AI use
I used Claude (an AI tool) to write the code and draft this README. My lecturer permitted AI use because the deadline was near.

## Question 1

Run:

```
cd q1-encapsulation
php index.php
```

Output:

```
PASTE OUTPUT HERE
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
PASTE OUTPUT HERE
```

### Explanation

`$name` is `protected`, so subclasses such as `SmartPhone` can use it. `$sku` is `private`, so only code in `Product` can use it; subclasses call `getSku()` instead.

Error from overriding `getSku()` in `FoodItem`:

```
PASTE ERROR HERE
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
PASTE OUTPUT HERE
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
PASTE OUTPUT HERE
```

### Explanation

`export()` is `final` so every report follows the same steps in the same order. `formatHeader()` and `formatRow()` are abstract because each format must supply its own.

The interface `Exportable` says what an exporter can do, so `saveReport()` accepts any of them. The abstract class `ReportExporter` holds the shared code and steps. The trait `Timestampable` is a reusable method that any class can include, whatever its parent.
