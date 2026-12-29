# DCIT 201: Programming I - Assignment 2 (OOP in PHP)

* **Name:** NANA YAA BOADIWAA ATAKORA
* **Student ID:** 22444092
* **Public Repository:** https://github.com/yaa24/dcit201-assignment2-php-22444092

---

## How to Run Each Question

Open a terminal in the root folder of this repository and run the `index.php` file inside each question's directory using the PHP CLI:

```bash
# Question 1: Encapsulation
php q1-encapsulation/index.php

# Question 2: Inheritance
php q2-inheritance/index.php

# Question 3: Polymorphism
php q3-polymorphism/index.php

# Question 4: Abstraction
php q4-abstraction/index.php
```

---

## Question 1: Encapsulation (Student Academic Record)

### Terminal Output

```text
Student: Konadu Owusu-Mensah (ID: 22454092)

--- Adding Valid Scores ---
DCIT 201 (84.5): Added
DCIT 203 (71.0): Added
MATH 223 (58.0): Added

--- Testing Rejected Scores ---
Score above 100 (105): Rejected
Duplicate course (DCIT 201): Rejected
Bad format (dcit201): Rejected

--- Summary & Grades ---
Courses Count: 3
Average Score: 71.17
Grade for DCIT 201: A
Grade for MATH 223: D+
Grade for unregistered course (PHYS 101): N/A

--- Testing Encapsulation & Errors ---
Empty name error caught: ERROR!!! Student name must be filled.
Private property error caught: Cannot access private property StudentRecord::$scores
Readonly property error caught: Cannot modify readonly property StudentRecord::$studentId

```

### README Questions

* **Difference between `private` and `readonly`:** A `private` property can only be read or altered internally and is not directly accessible by external code. Whereas a `readonly` property can be assigned a value only once, usually in the constructor, and cannot be changed afterward, even from inside the class.
* **Why `$studentId` is `public readonly` while `$scores` is `private`:** Declaring `$studentId` as `public readonly` enables other parts of the program to access the student's ID while locking it to prevent it from being modified after it has been set. On the other hand, making `$scores` `private` prevents external code from altering the array directly, ensuring that all new entries must go through `addScore()`, where the necessary validation checks are performed.

---

## Question 2: Inheritance (Campus Shop Products)

### Terminal Output

```text
Greek yoghurt (F-101) - GHS 95.00 | Expires: 2026-10-15
Quaker oats (F-001) - GHS 50.00 | Expires: 2027-08-30
Ninja Blender (E-101) - GHS 600.00 | Warranty: 15 months
iPhone 18 pro (S-109) - GHS 35,000.00 | Warranty: 19 months | Storage: 250GB

Is F-101 expired? Yes
Is F-001 expired? No

Phone after 10% discount:
iPhone 18 pro (S-109) - GHS 31,500.00 | Warranty: 19 months | Storage: 250GB

Is SmartPhone an instance of Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

```

### README Questions

* • Why $price and $name are protected while $sku is private: Using protected for $name and $price allows subclasses such as FoodItem and ElectronicItem to access these properties when needed while keeping them unavailable to unrelated external code. However, declaring $sku as private prevents both subclasses and external code from modifying the product's unique stock code, limiting retrieval of its value strictly to the getSku() method.

• Exact error when trying to override final method getSku(): Attempting to redeclare getSku() inside FoodItem produces the following fatal error: PHP Fatal error: Cannot override final method Product::getSku() in C:\Users\nanay\OneDrive\Documents\DCIT201\DCIT201 ASSIGNMENT\dcit201-assignment2-php-22444092\q2-inheritance\FoodItem.php on line 20.

---

## Question 3: Polymorphism (Checkout Payment Methods)

### Terminal Output

```text
--- Processing GHS 200.00 Checkouts ---
Method: MTN Mobile Money (0202345676) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Card ending in 0366 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method: Cash Payment | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: NIB Bank Bank Transfer | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

--- Testing Invalid Mobile Money Number ---
Error caught: ERROR!!! Mobile money number entered must be 10 digits starting with 0.
PS C:\Users\nanay\OneDrive\Documents\DCIT201\DCIT201 ASSIGNMENT\dcit201-assignment2-php-22444092> 


```

### README Questions

* How checkout() gives a different result for each object although its code never changes: The checkout() function accepts any object that follows the PaymentMethod interface and uses $method->getName() and $method->getFee($amount) to obtain the payment details. PHP automatically calls the methods belonging to the specific object provided. This is an example of polymorphism, allowing different payment methods to produce their own names and fees without changing the original function.

What you would need to add, and what you would not need to change, to support a new payment type such as a gift voucher: A new GiftVoucher class would need to be created to implement the PaymentMethod interface, with its own definitions of getName() and getFee(). An instance of this class would also be included in the test. There would be no need to change the existing interface, other payment classes, or the checkout() function.

---

## Question 4: Abstraction (Report Exporters)

### Terminal Output

```text
--- CSV Export ---
Student ID,Name,Score,Grade
22444092,Nana Yaa Atakora,88.5,A
22451018,Nhyira Osei,50,D
22463304,Kwame Mensah,68.5,C+
22470912,Sofia Appiah,90,A
Total records: 4, Generated on 2027-12-29

Saved CSV to: output/dcit201_scores.csv

--- Markdown Export ---
# DCIT 201 Lab Scores

| Student ID | Name | Score | Grade |
| --- | --- | --- | --- |
| 22444092 | Nana Yaa Atakora | 88.5 | A |
| 22451018 | Nhyira Osei | 50 | D |
| 22463304 | Kwame Mensah | 68.5 | C+ |
| 22470912 | Sofia Appiah | 90 | A |

Total records: 4 | Generated on 2027-01-27

Saved Markdown to: output/dcit201_scores.md

--- Testing Abstract Class Instantiation ---
Abstract class error caught: Cannot instantiate abstract class ReportExporter
```



* • Why export() is final while formatHeader() and formatRow() are abstract: Making export() final locks the main export sequence of header, rows, and footer so subclasses cannot modify the workflow. This ensures formatHeader() and formatRow() abstract forces each subclass to provide its own formatting rules for CSV or Markdown.
• Comparing the roles of the interface, the abstract class, and the trait: The Exportable interface defines the required public methods, export() and getFileExtension(), for outside code like saveReport(). The ReportExporter abstract class implements this interface while holding shared properties and the fixed export() workflow. Finally, the Timestampable trait provides the reusable stamp() helper method without needing extra inheritance.
---

## AI Tool Usage Statement

I used an AI tool to better understand certain OOP concepts, verify PHP syntax rules, clarify assignment requirements, and improve the Markdown formatting of this README.
