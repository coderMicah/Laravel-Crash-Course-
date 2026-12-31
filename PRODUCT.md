# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Someone learning this app. They open Home, the job list, and a single job to see what a stored listing actually contains. They are not hiring, and they are not applying.

## Product Purpose

Show the job records the application stores: a list of listings and one listing at a time. Success means a learner can tell what data exists, compare records, and read one record without the interface pretending to be a hiring product.

## Positioning

The board only presents the fields a job record has. A neighboring job site could not truthfully copy this by dropping employers, locations, and applications and still claiming to place people in work. This product does not place anyone; it shows the record.

## Operating Context

Laravel app with three public pages: `/` (home), `/jobs` (all listings), `/jobs/{id}` (one listing). Records live in the `job-listings` table and are loaded with Eloquent. A missing id returns 404. The dev server is `composer run dev`.

## Capabilities and Constraints

Confirmed fields on each job: `title`, `salary`, `description`. Salary is stored as a string; the factory fills it with a number between 10000 and 100000 and the description with one paragraph.

Do not invent companies, cities, logos, or an apply action. Do not add filters, accounts, or posting. Display formatting of the stored salary is allowed. Empty lists must stay honest.

Visual direction is undecided.

## Brand Commitments

The site name is **Job Listings**. The previous header wordmark "TodoFlow" is not the name.

## Evidence on Hand

Real content is whatever rows are in `job-listings`. There are no testimonials, customers, logos, or press assets. Future work must not fabricate those.

## Product Principles

- Show only stored facts.
- Make title, salary, and description easy to compare on the list and easy to read on the record.
- Teach the shape of a listing instead of simulating a career site.
- Home, the list, and the record are one product under one name.
