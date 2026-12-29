
# DCIT 201 Assignment 2

# Agbley Dennis Kwaku
# 22453196
# https://github.com/denn1s-ux/dcit201-assignment2-php-22453196.git

## Run

```
cd q1-encapsulation && php index.php && cd ..
cd q2-inheritance && php index.php && cd ..
cd q3-polymorphism && php index.php && cd ..
cd q4-abstraction && php index.php && cd ..
```

## Question 1

### Explanation

`private` limits *where* a property can be accessed: only inside the class. `readonly` limits *how often* it can be written: once, from inside the class, and never changed afterwards. `$studentId` is public readonly because anyone may read it but nobody may change it. `$scores` is private because it must change as courses are added, but only through `addScore()`, which validates each entry.

### Output
`````
Record: 10912345, Ama Mensah
Average with no scores: 0

DCIT 201 (85): added
MATH 223 (79.5): added
STAT 221 (44.5): added
DCIT 203 (105): rejected
DCIT 205 (-1): rejected
DCIT 201 (70): rejected
dcit201 (60): rejected

Score for DCIT 201: 85
Courses: 3
Average: 69.67
Grade for DCIT 201: A
Grade for MATH 223: B+
Grade for STAT 221: F
Grade for UGRC 110: N/A

Caught: Name cannot be empty.
Caught: Student ID must be exactly 8 digits.
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
`````

## Question 2

### Explanation

`$name` is protected, so subclasses can use it. `$sku` is private to `Product`, so `SmartPhone` cannot access it directly and must call `getSku()`.

Overriding `getSku()` in `FoodItem` gives:

```
Fatal error: Cannot override final method Product::getSku() in C:\Users\denni\OneDrive\Documents\dcit201-assignment2-php-22453196\q2-inheritance\products.php on line 46
```

`getSku()` is declared `final`, so no subclass may replace it. PHP rejects the class declaration with a fatal error.

### Output
`````
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-15
Electric Kettle (EL-001) - GHS 180.00, 12 months warranty
Galaxy A15 (PH-001) - GHS 2000.00, 24 months warranty, 128 GB storage

Checked on 2026-12-27:
FD-001: not expired
FD-002: expired

After 10% discount (GHS 1800):
Galaxy A15 (PH-001) - GHS 1800.00, 24 months warranty, 128 GB storage

SmartPhone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
`````

## Question 3

### Explanation

`checkout()` depends only on the `PaymentMethod` interface. When it calls `getName()` and `getFee()`, PHP runs the version belonging to the object's actual class. A gift voucher needs one new class (for example `GiftVoucher implements PaymentMethod`) and code that creates it. `checkout()`, the interface and the existing classes stay the same.

### Output
`````
Amount: GHS 200.00 | Method: MTN Mobile Money (0551237823) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50

Caught: Phone number must be 10 digits and must start with 0.
`````

## Question 4

### Explanation

`export()` is final so that every report follows the same steps: header, rows, footer. `formatHeader()` and `formatRow()` are abstract because each format must supply its own version.

The interface `Exportable` states what any exporter can do, and `saveReport()` depends on it. The abstract class `ReportExporter` holds the shared data and process. The trait `Timestampable` is a reusable piece of behaviour that any class can include, whatever its parent.

### Output
`````
Student ID,Name,Score
10912345,Ama Akuffo,85
10954321,Asantewaa Agbley,72.5
10967890,Amoakowaa Dennis,64
Records: 3. Generated on 2026-12-27

Saved to output/lab-scores.csv

# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10912345 | Ama Akuffo | 85 |
| 10954321 | Asantewaa Agbley | 72.5 |
| 10967890 | Amoakowaa Dennis | 64 |

Records: 3. Generated on 2026-12-27

Saved to output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
`````
## AI use

AI assistance was used review the requirements, and prepare the README