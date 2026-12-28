# DCIT 201 Assignment 2 – Object-Oriented Programming Principles in PHP

## Student Information

- Full Name: Ibrahim Nadia Olabimpe
- Student ID:22490463
- Course: DCIT 201 – Programming I
- Assignment: Assignment 2 – Object-Oriented Programming Principles in PHP
- GitHub Repository: https://github.com/Nadia-NIO/dcit201-assignment2-php-22490463

---

## Project Description

The assignment shows the four main principles of Object-Oriented Programming (OOP) using PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is stored in its own folder and includes a test program.

## Project Structure

dcit201-assignment2-php-22490463

q1-encapsulation/
StudentRecord.php
index.php

q2-inheritance/
Product.php
FoodItem.php
ElectronicItem.php
SmartPhone.php
index.php

q3-polymorphism/
PaymentMethod.php
Network.php
MobileMoney.php
CardPayment.php
CashPayment.php
BankTransfer.php
index.php

q4-abstraction/
Exportable.php
Timestampable.php
ReportExporter.php
CsvExporter.php
MarkdownExporter.php
index.php
output/
campus-report.csv
campus-report.md

screenshots/
q1-encapsulation.png
q2-inheritance.png
q3-polymorphism.png
q4-abstraction.png

README.md

```

---

# Question 1: Encapsulation – Student Academic Record

### How to Run

From the main project directory, run:
php q1-encapsulation/index.php in the terminal


### Output

===== STUDENT ACADEMIC RECORD =====

Student ID: 22490463
Student Name: Ibrahim Nadia Olabimpe.

===== ADDING SCORES =====
DCIT 201: bool(true)
DCIT 203: bool(true)
DCIT 211: bool(true)

===== TESTING INVALID SCORES =====
Score above 100: bool(false)
Duplicate course: bool(false)
Bad course code: bool(false)

--- ACADEMIC SUMMARY ---
Number of courses: 3
Average score: 74.67

---- COURSE GRADES ----
DCIT 201 Grade: A
DCIT 203 Grade: B+
DCIT 211 Grade: C
DCIT 210 Grade: N/A

===== TESTING ENCAPSULATION =====
Empty name rejected: Student name cannot be empty.
Private scores cannot be accessed from outside the class.
Student ID cannot be changed because it is readonly.

### Explanation: Private vs Readonly

The `private` access modifier does not allow direct access to a property from outside the class. A private property can only be accessed directly by methods within the class.

The `readonly` modifier allows a property to be read but prevents it from being changed after it has been initialized.

The `studentId` property is `public readonly` because other parts of the program need to read the student's ID, but it should not be changed after the object is created.

The `$scores` property is `private` because all score additions must pass through the `addScore()` method, which checks the course code, score range and duplicate entries.

---

# Question 2: Inheritance – Campus Shop Products

### How to Run
Type this in the terminal
```

php q2-inheritance/index.php

````

### Class Hierarchy

```text
                 Product
                 /     \
                /       \
          FoodItem    ElectronicItem
                           |
                        SmartPhone
````

### Output

----- CAMPUS SHOP PRODUCTS -----

**\_** PRODUCT SUMMARIES **\_**
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-10-15
Powdered Milk (FD-002) - GHS 85.00 | Expiry Date: 2027-12-31
Samsung Television (EL-001) - GHS 2,500.00 | Warranty: 24 months
Samsung Galaxy (SP-001) - GHS 4,500.00 | Warranty: 12 months | Storage: 256GB

**\_** CHECKING EXPIRY DATES **\_**
Rice expired? bool(true)
Milk expired? bool(false)

**\_** APPLYING DISCOUNT **\_**
Original phone price: GHS 4,500.00
Phone price after 10% discount: GHS 4,050.00

**\_** TESTING INHERITANCE **\_**
Is smartphone an ElectronicItem? bool(true)
Is smartphone a Product? bool(true)
SmartPhone parent class: ElectronicItem

### Explanation: Private vs Protected

A `private` property can only be accessed directly inside the class where it is declared.

A `protected` property can be accessed inside its own class and by classes that inherit from it.

The `$sku` property in `Product` is private, so `SmartPhone` cannot access it directly. It can obtain the SKU through the public `getSku()` method.

The `$name` and `$price` properties are protected, allowing child classes to inherit and access them.

### Why is getSku() final?

The `final` keyword prevents a child class from overriding a method inherited from its parent class.

For example, if `FoodItem` tries to override `getSku()`, PHP produces an error similar to:

```text
Fatal error: Cannot override final method Product::getSku()
```

This protects the original implementation of `getSku()` from being changed by child classes.

### Note on getSummary()

The assignment's instructions require subclasses to extend `getSummary()` using `parent::getSummary()`, while also describing the parent method as final.

These requirements conflict because PHP does not allow a final method to be overridden.

I therefore kept `getSummary()` non-final so that `FoodItem`, `ElectronicItem` and `SmartPhone` can extend the parent summary as required. The `getSku()` and `getPrice()` methods remain final.

---

# Question 3: Polymorphism – Campus Shop Payment System

### How to Run

```bash
php q3-polymorphism/index.php
```

### Output

**\_** TESTING COMPLETE **\_** php q3-polymorphism/index.phpS C:\Users\nadia\OneDrive - University of Ghana\DCIT 201\Coding Assignments\dcit201-assignment2-php-22490463>
------ CAMPUS SHOP PAYMENT SYSTEM ------

------ PAYMENT METHODS ------
MTN Mobile Money | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Card ending in 5678 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
GCB Bank Transfer | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

------ TOTAL PAYMENT FEES ------
Total fees collected: GHS 10.50

------ TESTING INVALID MOBILE MONEY ------
Invalid phone number rejected: Phone number must contain 10 digits and start with 0.

------ TESTING COMPLETE ------

### Explanation: Polymorphism

Polymorphism allows different classes to use the same method names while providing their own implementations.

In this assignment, `MobileMoney`, `CardPayment`, `CashPayment` and `BankTransfer` all implement the `PaymentMethod` interface.

The interface requires each class to provide `getName()` and `getFee()` methods.

Each payment class calculates its fee differently:

- Mobile Money charges 1% of the amount.
- Card Payment charges 2.5%.
- Cash Payment has no fee.
- Bank Transfer charges a flat GHS 3.50.

The `checkout()` function accepts a `PaymentMethod` object. It can work with all four payment classes without needing a separate checkout function for each one.

This demonstrates polymorphism because the same function call produces different results depending on the payment object passed to it.

---

# Question 4: Abstraction – Campus Shop Report Exporter

### How to Run

php q4-abstraction/index.php

### Output

===== CAMPUS SHOP REPORT EXPORTER =====

===== CSV REPORT =====
Product,Price,Quantity
Jasmine Rice,120,5
Powdered Milk,85,3
Samsung Phone,4500,2
Total Records: 3
Generated on 2026-12-28

===== MARKDOWN REPORT =====

# Campus Shop Report

| Product       | Price | Quantity |
| ------------- | ----- | -------- |
| Jasmine Rice  | 120   | 5        |
| Powdered Milk | 85    | 3        |
| Samsung Phone | 4500  | 2        |

Total Records: 3
Generated on 2026-12-28

===== SAVING REPORTS =====
CSV report saved: q4-abstraction/output/campus-report.csv
Markdown report saved: q4-abstraction/output/campus-report.md

===== TESTING ABSTRACTION =====
Abstract class cannot be instantiated directly.

===== TESTING COMPLETE =====

### Explanation: Interface, Trait and Abstract Class

**Interface – Exportable**

The `Exportable` interface defines the methods that every report exporter must implement. These are `export()` and `getFileExtension()`.

**Trait – Timestampable**

The `Timestampable` trait provides the reusable `stamp()` method, which adds the report generation date.

**Abstract Class – ReportExporter**

The `ReportExporter` abstract class provides the shared structure and export process. It cannot be instantiated directly.

It declares `formatHeader()` and `formatRow()` as abstract methods, requiring child classes to provide their own formatting implementations.

**Child Classes – CsvExporter and MarkdownExporter**

`CsvExporter` formats the report as comma-separated values, while `MarkdownExporter` formats the report as a Markdown table.

### Why is export() final?

The `export()` method is final to ensure that all report exporters follow the same general export process.

The child classes can customize the header and row formatting, but they cannot replace the overall export process.

### Why can't ReportExporter be instantiated directly?

An abstract class is incomplete because it may contain abstract methods without implementations.

For this reason, PHP does not allow an abstract class to be instantiated directly.

An error similar to the following is produced:

```text
Fatal error: Cannot instantiate abstract class ReportExporter
```

A child class such as `CsvExporter` or `MarkdownExporter` provides the missing implementations and can therefore be instantiated.

---

# AI Tool Usage Declaration

I used ChatGPT as an AI learning and assistance tool during this assignment.

It helped me understand PHP and Object-Oriented Programming concepts, Understand what the assignments required, It helped me with the errors I got, It also helped me to complete the rest of some of my code.

I went through the code, ran the programs, and checked their outputs.

---
