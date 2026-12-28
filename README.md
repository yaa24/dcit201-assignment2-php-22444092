# DCIT 201: Programming I - Assignment 2 (OOP in PHP)

* **Name:** NANA YAA BOADIWAA ATAKORA
* **Student ID:** 22444092
* **Public Repository:** https://github.com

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
[Paste the exact output from running php q1-encapsulation/index.php here]
```

### README Questions

* **Difference between `private` and `readonly`:** A `private` property can only be read or altered internally and is not directly accessible by external code. Whereas a `readonly` property can be assigned a value only once, usually in the constructor, and cannot be changed afterward, even from inside the class.
* **Why `$studentId` is `public readonly` while `$scores` is `private`:** Declaring `$studentId` as `public readonly` enables other parts of the program to access the student's ID while locking it to prevent it from being modified after it has been set. On the other hand, making `$scores` `private` prevents external code from altering the array directly, ensuring that all new entries must go through `addScore()`, where the necessary validation checks are performed.

---

## Question 2: Inheritance (Campus Shop Products)

### Terminal Output

```text
[Paste output after completing Q2]
```

### README Questions

* [To be completed after Q2]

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
