# DCIT 201: Programming I, Assignment 2
## Object-Oriented Programming Principles in PHP
 
- **Name:** Wenaweme Bazinaveme
- **Student ID:** 22441301
- **Repository:** https://github.com/bazinavemewenaweme-max/dcit201-assignment2-php-22441301.
- 
| Folder | Principle | What it models |
|---|---|---|
| `q1-encapsulation` | Encapsulation | Student academic record |
| `q2-inheritance` | Inheritance | Campus shop products |
| `q3-polymorphism` | Polymorphism | Checkout payment methods |
| `q4-abstraction` | Abstraction | Report exporters (CSV and Markdown) |
 
## How to run
 
You need PHP 8.1 or newer. It was tested with PHP 8.3. From the top folder of the repository:
 
```bash
cd q1-encapsulation && php index.php
cd ../q2-inheritance && php index.php
cd ../q3-polymorphism && php index.php
cd ../q4-abstraction && php index.php
```
 
Question 4 saves `lab-scores.csv` and `lab-scores.md` in `q4-abstraction/output/`.
 
## Question 1: Encapsulation
 
### Output
 
```text
bool(true)
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)
Courses: 3
Average: 73.33
DCIT 201 grade: A
MATH 121 grade: C
DCIT 101 grade: B+
math 132 grade: N/A
Empty name rejected: Name cannot be empty
scores is private: Cannot access private property StudentRecord::$scores
studentId is readonly: Cannot modify readonly property StudentRecord::$studentId
 
--- More rejected scores ---
DCIT 205 with -5: rejected
DCIT205 with 70: rejected
DCT 205 with 70: rejected
DCIT 2050 with 70: rejected
 
--- Grade boundaries ---
80 = A
79 = B+
75 = B+
74 = B
70 = B
69 = C+
65 = C+
64 = C
60 = C
59 = D+
55 = D+
54 = D
50 = D
49 = E
45 = E
44 = F
0 = F
 
Average with no scores: 0
Bad ID rejected: Student ID must be 8 digits long
```
 
### Difference between private and readonly
 
`private` controls who can access a property: only code inside the class that declares it. `readonly` controls changes: the property is set once and cannot be changed afterwards, even by the class itself.
 
`$studentId` is `public readonly` because other code may need to read it, but it must never change. `$scores` is `private` because it changes as courses are added, and every change must pass the checks in `addScore()`.
 
## Question 2: Inheritance
 
### Output
 
```text
Milk 1L (FD-002) - GHS 25.00 - Expires: 2020-01-15
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expires: 2099-12-31
Electric Kettle (EL-002) - GHS 350.00 - Warranty: 6 months
Samsung Galaxy A15 (EL-001) - GHS 1,800.00 - Warranty: 12 months - Storage: 128GB
 
Milk expired? Yes
Rice expired? No
 
After 10% discount:
Samsung Galaxy A15 (EL-001) - GHS 1,620.00 - Warranty: 12 months - Storage: 128GB
 
bool(true)
bool(true)
bool(true)
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
 
Rice expired on its expiry date? No
After an invalid 120% discount: Samsung Galaxy A15 (EL-001) - GHS 1,620.00 - Warranty: 12 months - Storage: 128GB
sku is private: Cannot access private property Product::$sku
Using getSku(): EL-001
```
 
### Class hierarchy
 
```text
Product
├── FoodItem
└── ElectronicItem
    └── SmartPhone
```
 
### Why SmartPhone can use $this->name but not $this->sku
 
`$name` is `protected`, so subclasses can use it. `$sku` is `private` to `Product`, so subclasses must call `getSku()`. I tested this in a temporary subclass of `SmartPhone`:
 
```text
name: Samsung Galaxy A15
 
Warning: Undefined property: TestPhone::$sku in try_sku.php on line 6
sku: NULL
```
 
### Trying to override getSku() in FoodItem
 
```text
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 16
```
 
`getSku()` is declared `final`, so no subclass can override it. I removed the method afterwards.
 
## Question 3: Polymorphism
 
### Output
 
```text
Amount: GHS 200.00 | Payment Method: Mobile Money (MTN-0244123456) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Payment Method: Card ending in 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Payment Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Payment Method: Bank Transfer (GCB) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Phone number must start from 0 and must be 10 digits long
 
--- Other networks ---
Amount: GHS 50.00 | Payment Method: Mobile Money (Telecel-0201112233) | Fee: GHS 0.50 | Total: GHS 50.50
Amount: GHS 50.00 | Payment Method: Mobile Money (AirtelTigo-0571234567) | Fee: GHS 0.50 | Total: GHS 50.50
 
--- More invalid numbers ---
Rejected 1241234567: Phone number must start from 0 and must be 10 digits long
Rejected 02412345ab: Phone number must start from 0 and must be 10 digits long
```
 
### How checkout() works for every payment type
 
`checkout()` accepts any `PaymentMethod` and calls `getName()` and `getFee()`. PHP runs the version belonging to the actual object, so no `if`, `switch` or `instanceof` is needed.
 
To add a gift voucher, I would write a `GiftVoucher` class that implements `PaymentMethod` and create an object of it. `checkout()`, the interface and the existing payment classes would not change.
 
## Question 4: Abstraction
 
### Output
 
```text
student_id,name,lab,score
22441301,Wenaweme,Lab 1,18
22441302,Ama,Lab 1,16
22441303,Kwame,Lab 1,20
Total records: 3 | Generated on 2026-12-28
 
# Lab Scores
 
| student_id | name | lab | score |
| --- | --- | --- | --- |
| 22441301 | Wenaweme | Lab 1 | 18 |
| 22441302 | Ama | Lab 1 | 16 |
| 22441303 | Kwame | Lab 1 | 20 |
 
Total records: 3 | Generated on 2026-12-28
 
Saved: output/lab-scores.csv
Saved: output/lab-scores.md
Rejected: Cannot instantiate abstract class ReportExporter
 
CsvExporter is Exportable: true
MarkdownExporter is Exportable: true
Export with no rows: Total records: 0 | Generated on 2026-12-28
```
 
### Why export() is final, and formatHeader() and formatRow() are abstract
 
`export()` defines the steps every report follows: the header, then one line per row, then the footer. It is `final` so that no subclass can reorder or skip these steps.
 
`formatHeader()` and `formatRow()` are the parts that differ between formats. They are `abstract` because the parent class cannot know how each format should look, so every concrete exporter must supply them. This is known as the Template Method pattern.
 
### Roles of the interface, abstract class and trait
 
| | `Exportable` (interface) | `ReportExporter` (abstract class) | `Timestampable` (trait) |
|---|---|---|---|
| **Role** | States what an exporter must do | Holds the shared data and export steps | Provides reusable timestamp code |
| **Contains** | `export()` and `getFileExtension()` signatures | Title, date, constructor, `export()`, `formatFooter()` and abstract methods | The `stamp()` method |
| **Used by** | `saveReport()` | `CsvExporter` and `MarkdownExporter` extend it | `ReportExporter` uses it |
| **Limit per class** | Many | One parent class | Many |
 
`saveReport()` depends only on `Exportable`, so it would also accept an exporter that does not extend `ReportExporter`.
 
## Use of AI tools
 
I used Claude (an AI assistant by Anthropic). It checked my code against the requirements and pointed out fixes. It also drafted how my README should look like, including how i should write answers and the compiler error experiments in the README.
