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
[Paste output after completing Q3]
```

### README Questions

* [To be completed after Q3]

---

## Question 4: Abstraction (Report Exporters)

### Terminal Output

```text
[Paste output after completing Q4]
```

### README Questions

* [To be completed after Q4]

---

## AI Tool Usage Statement

I used an AI tool to better understand certain OOP concepts, verify PHP syntax rules, clarify assignment requirements, and improve the Markdown formatting of this README.
