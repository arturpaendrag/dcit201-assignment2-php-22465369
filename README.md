# dcit201-assignment2-php-22465369
# DCIT 201 Assignment 2: Object-Oriented Programming Principles in PHP

**Name:** Midodzi Emmanuel Mawuli  
**Student ID:** 22465369  
**Repository link:** https://github.com/arturpaendrag/dcit201-assignment2-php-22465369

---

## Question 1: Encapsulation

### How to run

```bash
cd q1-encapsulation
php index.php
```

### Output

```text
=== Question 1: Student Academic Record ===

Created record for: Kwame Mensah (ID: 10987654)
Initial average (no scores): 0

Adding valid scores:
bool(true)
bool(true)
bool(true)
bool(true)

Rejecting invalid scores/codes:
Score above 100: bool(false)
Duplicate course: bool(false)
Badly formatted course code: bool(false)

Course count: 4
Average score: 66.13
DCIT 201 grade: A
DCIT 203 grade: B
MATH 223 grade: C+
STAT 221 grade: F
UNKN 999 grade: N/A

Caught expected exception (empty name): Student name cannot be empty.
Caught expected error (accessing private $scores): Cannot access private property StudentRecord::$scores
Caught expected error (modifying readonly $studentId): Cannot modify readonly property StudentRecord::$studentId
```

### Difference between private and readonly

A `private` property can only be accessed or modified inside the class that declares it, whilst a `readonly` property can only be initialized once (typically in the constructor) and cannot be reassigned anywhere afterward, even inside the same class.

### Why $studentId is public and readonly while $scores is private

External code (like the faculty dashboard) often needs to read a student's ID directly, and making it `readonly` guarantees it can never be altered after the record is created. `$scores`, on the other hand, is an array whose contents must be validated (course code format, 0–100 range, no duplicates). Making `$scores` private forces all modifications to go through `addScore()`, protecting the data integrity.

---

## Question 2: Inheritance

### How to run

```bash
cd q2-inheritance
php index.php
```

### Output

```text
=== Question 2: Campus Shop Products ===

Evaporated Milk (FD-002) - GHS 18.50 | Expires: 2026-10-01
Expired today (2026-12-29)? Yes

Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-08-15
Expired today (2026-12-29)? No

Electric Toaster (EL-010) - GHS 250.00 | Warranty: 12 months

Phone before discount:
Galaxy A55 (SP-001) - GHS 4500.00 | Warranty: 24 months | Storage: 128GB
Phone after 10% discount:
Galaxy A55 (SP-001) - GHS 4050.00 | Warranty: 24 months | Storage: 128GB

SmartPhone instanceof ElectronicItem: true
SmartPhone instanceof Product: true
Parent class of SmartPhone: ElectronicItem
Parent class of ElectronicItem: Product
```

### Why SmartPhone can use $this->name but not $this->sku

`$name` is declared `protected` in `Product`, so it is accessible inside `Product` and all of its subclasses (including `SmartPhone`). `$sku` is declared `private` in `Product`, which means only methods defined inside `Product` itself can access it directly. Subclasses must use `getSku()`.

### Overriding getSku()

Error message:

```text
Fatal error: Cannot override final method Product::getSku() in ...\q2-inheritance\FoodItem.php on line 32
```

Explanation: this is because `getSku()` is marked `final` in `Product`. PHP forbids any subclass from changing its implementation, guaranteeing that every product returns its SKU consistently.

---

## Question 3: Polymorphism

### How to run

```bash
cd q3-polymorphism
php index.php
```

### Output

```text
=== Question 3: Checkout Payment Methods ===

Method: MTN Mobile Money (0241234567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Card ending in 0366 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method: Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

Caught expected exception (invalid MoMo number): Phone number must be 10 digits starting with 0.
```

### How checkout() gives a different result for each object although its code never changes

`checkout()` accepts any object implementing the `PaymentMethod` interface. At runtime, PHP uses polymorphism (dynamic dispatch) to call the specific `getName()` and `getFee()` implementation belonging to the object passed in.

### Adding a new payment type (for example, gift vouchers)

**What I would add:** a new class (e.g. `GiftVoucher implements PaymentMethod`) that defines `getName()` and `getFee()`.

**What I would not need to change:** I would not modify `PaymentMethod`, `checkout()`, or any of the existing payment classes.

---

## Question 4: Abstraction

### How to run

```bash
cd q4-abstraction
php index.php
```

### Output

```text
=== Question 4: Report Exporters ===

--- CSV Output ---
StudentID,Name,LabScore
10987654,Kwame Mensah,88
10987655,Ama Osei,94
10987656,Yaw Boateng,76
Total records: 3 | Generated on 2026-12-29

--- Markdown Output ---
# DCIT 201 Lab Scores

| StudentID | Name | LabScore |
| --- | --- | --- |
| 10987654 | Kwame Mensah | 88 |
| 10987655 | Ama Osei | 94 |
| 10987656 | Yaw Boateng | 76 |

*Total records: 3 | Generated on 2026-12-29*

Saved CSV to: output/lab_scores.csv
Saved Markdown to: output/lab_scores.md

Caught expected error (instantiating abstract class): Cannot instantiate abstract class ReportExporter
```

### Why export() is final while formatHeader() and formatRow() are abstract

This applies the Template Method pattern. `export()` is `final` to lock down the overall workflow (header → rows → footer) so no subclass can break the order. `formatHeader()` and `formatRow()` are `abstract` because each output format (CSV, Markdown, etc.) must supply its own formatting rules.

### Roles of the interface, the abstract class and the trait

**Interface (`Exportable`):** defines a strict contract (what any exportable object must do: `export()` and `getFileExtension()`) without providing implementation.

**Abstract class (`ReportExporter`):** provides a shared base for related exporters, holding common properties (`$title`, `$date`) and shared workflow logic (`export()`, `formatFooter()`), and requiring subclasses to fill in the missing pieces.

**Trait (`Timestampable`):** allows horizontal code reuse (`stamp()`) that can be plugged into any class without forcing an inheritance hierarchy.

---

## Use of AI tools

I used Claude and ChatGPT to check my code against the assignment criteria and suggest fixes where applicable, to help draft README structure and format it appropriately, and to guide me in running the programs.