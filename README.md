# Expense Tracker Dashboard (Laravel)

A full-stack personal finance and expense tracking web application built with **Laravel**, **Tailwind CSS**, and **Chart.js**. Users can securely create accounts, log daily income and expenses, set monthly budget limits, filter transactions, visualize spending breakdowns, and export reports to CSV.

## Screenshot

![Expense Tracker Dashboard](docs/dashboard.png)

## Features

- **User Authentication & Data Isolation:** Secure registration, login, and profile management powered by Laravel Breeze. Every user's transactions and budget limits are strictly isolated.
- **Full Transaction CRUD:** Add, edit (via interactive modal), and delete income or expense records with descriptions, amounts, categories, and dates.
- **Real-Time Financial Summary:** Automatic calculation of Net Balance, Total Income, and Total Expenses for the selected month.
- **Monthly Budget Limit:** Set a custom monthly spending cap with a dynamic progress bar that visually shifts color (green, yellow, red) as expenses approach the limit.
- **Interactive Filtering & Search:** Filter transactions by month, type (`All`, `Income`, `Expense`), or search by description and category.
- **Visual Analytics:** Interactive Doughnut chart powered by Chart.js comparing income versus expenses.
- **CSV Export:** Download a CSV report of the selected month's transactions with a single click.
- **Database Seeder:** Includes ready-to-use demo data for quick testing and previews.

## Tech Stack

- **Backend:** PHP, Laravel, Laravel Breeze
- **Database:** SQLite (default) / MySQL compatible
- **Frontend:** Blade Templates, Tailwind CSS, Vite
- **Charts:** Chart.js

## Installation & Local Setup

1. **Clone the repository:**
   ```bash
   git clone [https://github.com/sera-m2432/expense-tracker.git](https://github.com/sera-m2432/expense-tracker.git)
   cd expense-tracker
   
Demo Credentials
Email: demo@expensetracker.com
Password: password123

Author
Sara Mohamed
Full-Stack & AI Systems Developer | Pearson Certified