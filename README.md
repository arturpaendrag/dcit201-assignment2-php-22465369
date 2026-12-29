# dcit201-assignment2-php-22465369
# DCIT201 Assignment 2: Object Oriented Programming Principles in PHP

Name: Midodzi Emmanuel Mawuli
Student I.D.: 22465369
Repository Link:

Question 1: Encapsulation

How to run:
cd q1-encapsulation
php index.php

Output:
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

Difference between private and readonly:
A private property can only be accessed or modified inside the class that declares it whilst a readonly property can only be initialized once (typically in the constructor) and cannot be reassigned anywhere afterward, even inside the same class.

Why $studentId is public and readonly while $scores is private:
External code (like the faculty dashboard) often needs to read a student's ID directly, and making it readonly guarantees it can never be altered after the record is created. $scores, on the other hand, is an array whose contents must be validated (course code format, 0–100 range, no duplicates). Making $scores private forces all modifications to go through addScore(), protecting the data integrity.



Question 2: Inheritance




Question 3: Polymorphism

Question 4: Abstraction

A.I. use statement