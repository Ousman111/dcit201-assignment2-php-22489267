# DCIT 201 Assignment 2: Object-Oriented Programming Principles in PHP

**Full Name:** Ousmane Yakubu Sy  
**Student ID:** 22489267  
**Course:** DCIT 201 – Programming I  
**GitHub Repository:** https://github.com/Ousman111/dcit201-assignment2-php-22489267

---

## Project Overview

This project demonstrates four object-oriented programming principles using PHP:

1. Encapsulation – Student Academic Record
2. Inheritance – Campus Shop Products
3. Polymorphism – Checkout Payment Methods
4. Abstraction – Report Exporters

Each question is stored in its own folder and includes an `index.php` file that demonstrates and tests the required functionality.

## Requirements

- PHP 8.1 or later
- A terminal or command prompt
- Git (for version control)

## How to Run the Programs

Open a terminal in the project root folder and run each question using:

**Question 1 – Encapsulation**
```bash
php q1-encapsulation/index.php
```

**Question 2 – Inheritance**
```bash
php q2-inheritance/index.php
```

**Question 3 – Polymorphism**
```bash
php q3-polymorphism/index.php
```

**Question 4 – Abstraction**
```bash
php q4-abstraction/index.php
```

---

# Question 1: Encapsulation – Student Academic Record

## Files

- `StudentRecord.php`
- `index.php`

## Program Output

```text
===== STUDENT ACADEMIC RECORD =====

Student ID: 22489267
Student Name: Ousmane Yakubu Sy

ADDING VALID SCORES:
bool(true)
bool(true)
bool(true)
bool(true)

TESTING INVALID SCORES:
bool(false)

TESTING DUPLICATE COURSE:
bool(false)

TESTING BAD COURSE CODE:
bool(false)

ACADEMIC SUMMARY:
Number of Courses: 4
Average Score: 69

COURSE GRADES:
DCIT 201: A
DCIT 202: B+
DCIT 203: C+
DCIT 204: E
DCIT 299: N/A

TESTING EMPTY NAME:
Rejected: Name cannot be empty.

TESTING PRIVATE SCORES:
Access denied: Cannot access private property StudentRecord::$scores

TESTING READONLY STUDENT ID:
Change rejected: Cannot modify readonly property StudentRecord::$studentId

TESTING INVALID STUDENT ID:
Rejected: Student ID must contain exactly 8 digits.

TESTING EMPTY ACADEMIC RECORD:
Average with no scores: 0

===== END OF TEST =====
```

## README Questions

### 1. Why should `$scores` be private instead of public?

The `$scores` property should be private because it contains the student's academic results. If it were public, other parts of the program could change the scores directly without following the validation rules.

Making it private protects the data. The `addScore()` method controls how scores are added by checking that the course code is valid, the score is between 0 and 100, and the course has not already been added.

### 2. Why is `$studentId` public readonly while `$scores` is private?

The student ID is public readonly because other parts of the program need to read it, but it should not be changed after the object is created.

The scores are private because they need protection from direct modification. They should only be accessed or changed through the methods provided by the class.

---

# Question 2: Inheritance – Campus Shop Products

## Files

- `Product.php`
- `FoodItem.php`
- `ElectronicItem.php`
- `SmartPhone.php`
- `index.php`

## Program Output

```text
===== CAMPUS SHOP PRODUCTS =====

PRODUCT SUMMARIES:
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2026-12-15
Fresh Milk (FD-002) - GHS 25.00 | Expires: 2027-01-15
HP Laptop (EL-001) - GHS 4,500.00 | Warranty: 24 months
Samsung Galaxy S25 (SP-001) - GHS 8,500.00 | Warranty: 24 months | Storage: 256GB

FOOD EXPIRY CHECKS:
Jasmine Rice expired: Yes
Fresh Milk expired: No

SMARTPHONE DISCOUNT:
Original price: GHS 8,500.00
Price after 10% discount: GHS 7,650.00
Updated summary: Samsung Galaxy S25 (SP-001) - GHS 7,650.00 | Warranty: 24 months | Storage: 256GB

INHERITANCE CHECKS:
Is the smartphone an ElectronicItem? Yes
Is the smartphone a Product? Yes
SmartPhone's immediate parent class: ElectronicItem

===== END OF TEST =====
```

## README Questions

### 1. Why can `SmartPhone` access `$this->name` but not `$this->sku`?

The `$name` property is protected in the `Product` class. Protected properties can be accessed inside the parent class and its child classes. This allows `SmartPhone` to access the inherited name.

The `$sku` property is private. Private properties can only be accessed directly inside the class where they are declared. Therefore, `SmartPhone` cannot directly access `$sku`. It can obtain the SKU through the inherited public `getSku()` method.

### 2. What happens when a child class tries to override `getSku()`?

The `getSku()` method is declared as `final` in the `Product` class. PHP does not allow a child class to override a final method.

The test produced this error:

```text
Fatal error: Cannot override final method Product::getSku()
```

This demonstrates that the `final` keyword prevents child classes from changing the implementation of that method.

### 3. Note about the `getSummary()` requirement

The assignment describes `getSummary()` as final but also requires the child classes to override it to include their own details. These two requirements conflict because PHP does not allow a final method to be overridden.

To satisfy the required product summaries, `getSummary()` was therefore implemented as a non-final method, allowing `FoodItem`, `ElectronicItem`, and `SmartPhone` to extend the summary.

---

# Question 3: Polymorphism – Checkout Payment Methods

## Files

- `Network.php`
- `PaymentMethod.php`
- `MobileMoney.php`
- `CardPayment.php`
- `CashPayment.php`
- `BankTransfer.php`
- `index.php`

## Program Output

```text
===== CAMPUS SHOP CHECKOUT =====

Payment Method: MTN Mobile Money (0241234567)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00

Payment Method: Card Payment ending in 5678
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00

Payment Method: Cash
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00

Payment Method: Bank Transfer (GCB Bank)
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50

TOTAL FEES COLLECTED: GHS 10.50

TESTING INVALID MOBILE MONEY NUMBER:
Rejected: Phone number must contain 10 digits and start with 0.

===== END OF TEST =====
```

## README Questions

### 1. How does polymorphism work in the `checkout()` function?

Polymorphism allows objects of different classes to be treated through the same interface.

The `checkout()` function accepts a `PaymentMethod` object. Mobile Money, Card Payment, Cash Payment, and Bank Transfer all implement this interface.

Each payment class provides its own implementation of `getName()` and `getFee()`. When `checkout()` calls these methods, PHP uses the implementation belonging to the actual object passed to it.

This means the function does not need separate `if`, `switch`, or `instanceof` checks for every payment type.

### 2. How could a `GiftVoucher` payment method be added without changing `checkout()`?

A new `GiftVoucher` class could implement the existing `PaymentMethod` interface.

It would provide its own `getName()` and `getFee()` methods. The new object could then be added to the list of payment methods passed to the existing `checkout()` function.

Because it follows the same interface, the checkout function would work with it without needing to be changed.

---

# Question 4: Abstraction – Report Exporters

## Files

- `Exportable.php`
- `Timestampable.php`
- `ReportExporter.php`
- `CsvExporter.php`
- `MarkdownExporter.php`
- `saveReport.php`
- `index.php`
- `output/student_report.csv`
- `output/student_report.md`

## Program Output

```text
===== REPORT EXPORTER TEST =====

CSV REPORT:
Student Academic Report
Name,Course,Score
Ousmane,DCIT 201,85
Mary,DCIT 202,78
John,DCIT 203,90

Records: 3
Generated on 2026-12-21

MARKDOWN REPORT:
# Student Academic Report

| Name | Course | Score |
| --- | --- | --- |
| Ousmane | DCIT 201 | 85 |
| Mary | DCIT 202 | 78 |
| John | DCIT 203 | 90 |

Records: 3
Generated on 2026-12-21

SAVING REPORTS:
CSV saved to: q4-abstraction/output/student_report.csv
Markdown saved to: q4-abstraction/output/student_report.md

TESTING ABSTRACT CLASS:
Rejected: Cannot instantiate abstract class ReportExporter

===== END OF TEST =====
```

## README Questions

### 1. Why is the `export()` method final?

The `export()` method is final because it controls the main report-exporting process. It creates the header, processes each row, and adds the footer.

Making it final ensures that all report exporters follow the same overall process. Child classes cannot replace or change that process.

### 2. Why are `formatHeader()` and `formatRow()` abstract?

Different report formats require different ways of displaying information.

For example, CSV uses commas to separate values, while Markdown uses headings and table formatting.

The abstract methods require each child exporter to provide its own implementation of these formatting operations.

### 3. What is the difference between an interface, an abstract class, and a trait?

**Interface:** An interface defines methods that a class must implement. In this project, `Exportable` requires classes to provide `export()` and `getFileExtension()`.

**Abstract class:** An abstract class can contain both abstract methods and completed methods. `ReportExporter` provides shared report-exporting logic and requires child classes to implement the format-specific methods.

**Trait:** A trait allows reusable methods to be shared among classes without requiring inheritance. In this project, `Timestampable` provides the `stamp()` method used to add the report generation date.

---

# AI Use Statement

I used an AI tool to help interpret the assignment requirements and to explain object-oriented programming concepts used in this work.

The AI tool was used for clarification and learning support only.
All design decisions, code, and written explanations in this submission were produced and verified by me.

I take full responsibility for understanding and verifying the submitted work.

---

## Conclusion

This assignment demonstrates the four major object-oriented programming principles in PHP: encapsulation, inheritance, polymorphism, and abstraction. Each question includes its own implementation and test program, and the README documents how to run the programs and understand the solutions.